<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Showtime;
use App\Models\TicketType;
use App\Http\Services\BookingService;
use Illuminate\Http\Request;
use App\Models\Coupon;
class BookingController extends Controller
{
    /**
     * Koltuk seçimi sayfası.
     */
    public function create(Showtime $showtime)
    {
        $showtime->load([
            'movie',
            'hall.cinema',
        ]);

        // Salondaki bütün koltukları getir.
        $seats = $showtime->hall->seats()
            ->orderBy('row')
            ->orderBy('number')
            ->get();

        // Bu seans için dolu veya rezerve edilmiş koltukları getir.
        $takenSeatIds = Booking::where('showtime_id', $showtime->id)
            ->whereIn('status', ['pending', 'paid'])
            ->where(function ($query) {
                $query->where('status', 'paid')
                    ->orWhere('expires_at', '>', now());
            })
            ->with('tickets')
            ->get()
            ->flatMap(function ($booking) {
                return $booking->tickets->pluck('seat_id');
            })
            ->unique()
            ->values()
            ->all();

        // Bilet türlerini getir.
        $ticketTypes = TicketType::all();

        // JavaScript'e gönderilecek JSON verisi.
        $ticketTypesJson = $ticketTypes->toJson();

        return view('bookings.create', compact(
            'showtime',
            'seats',
            'takenSeatIds',
            'ticketTypesJson'
        ));
    }

    /**
     * Rezervasyon ödeme sayfası.
     */
    public function checkout(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load([
            'showtime.movie',
            'showtime.hall.cinema',
            'tickets.seat',
            'tickets.ticketType',
        ]);

        // if ($booking->expires_at < now()) {
        //     return redirect()
        //         ->route('tickets.index')
        //         ->with('error', 'Rezervasyon süreniz dolmuş.');
        // }

        return view('bookings.checkout', compact('booking'));
    }

    /**
     * Ödeme işlemi.
     */
    public function pay(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->expires_at->isPast()) {
            return redirect()
                ->route('tickets.index')
                ->with('error', 'Rezervasyon süreniz dolmuş.');
        }

        if ($booking->status === 'paid') {
            return redirect()->route('bookings.success', $booking);
        }

        return back()->with(
            'error',
            'Ödeme sağlayıcısı henüz yapılandırılmadı.'
        );
    }

    /**
     * Başarılı ödeme sayfası.
     */
    public function success(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_unless($booking->status === 'paid', 403);

        $booking->load([
            'showtime.movie',
            'showtime.hall.cinema',
            'tickets.seat',
            'tickets.ticketType',
        ]);

        return view('booking.success', compact('booking'));
    }

    /**
     * Yeni rezervasyon oluştur.
     */
  public function store(
    StoreBookingRequest $request,
    Showtime $showtime,
    BookingService $bookingService
) {
    $booking = $bookingService->create(
        $showtime,
        $request->validated()['seats'],
        auth()->id()
    );

    return redirect()
        ->route('bookings.checkout', $booking)
        ->with('success', 'Rezervasyonunuz başarıyla oluşturuldu.');
}

/**
 * Rezervasyona kupon uygula.
 */
public function applyCoupon(Request $request, Booking $booking)
{
    abort_unless($booking->user_id === auth()->id(), 403);

    if ($booking->status !== 'pending' || $booking->expires_at->isPast()) {
        return redirect()
            ->route('tickets.index')
            ->with('error', 'Rezervasyonunuz artık geçerli değil.');
    }

    $request->validate([
        'coupon_code' => ['required', 'string', 'max:50'],
    ]);

    $coupon = Coupon::where('code', strtoupper(trim($request->coupon_code)))
        ->where('is_active', true)
        ->first();

    if (!$coupon) {
        return back()->withErrors([
            'coupon_code' => 'Geçersiz veya pasif kupon kodu.',
        ]);
    }

    if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
        return back()->withErrors([
            'coupon_code' => 'Bu kupon henüz kullanıma açılmadı.',
        ]);
    }

    if ($coupon->expires_at && $coupon->expires_at->isPast()) {
        return back()->withErrors([
            'coupon_code' => 'Bu kuponun kullanım süresi dolmuş.',
        ]);
    }

    if (
        $coupon->usage_limit !== null &&
        $coupon->used_count >= $coupon->usage_limit
    ) {
        return back()->withErrors([
            'coupon_code' => 'Kuponun kullanım limiti dolmuş.',
        ]);
    }

    $subtotal = (float) $booking->tickets()->sum('price');

    if ($subtotal < (float) $coupon->min_order_amount) {
        return back()->withErrors([
            'coupon_code' => 'Bu kupon için minimum sepet tutarı ' .
                number_format($coupon->min_order_amount, 2, ',', '.') . ' ₺ olmalıdır.',
        ]);
    }

    if ($coupon->discount_type === 'percentage') {
        $discount = $subtotal * ((float) $coupon->discount_value / 100);
    } else {
        $discount = (float) $coupon->discount_value;
    }

    // İndirim toplam tutarı aşamaz.
    $discount = min($discount, $subtotal);

    $booking->update([
        'coupon_id' => $coupon->id,
        'discount_amount' => round($discount, 2),
        'total_price' => round($subtotal - $discount, 2),
    ]);

    return back()->with('success', 'Kupon başarıyla uygulandı.');
}

}
