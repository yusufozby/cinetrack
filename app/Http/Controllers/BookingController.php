<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Showtime;
use App\Models\TicketType;
use App\Http\Services\BookingService;
use Illuminate\Http\Request;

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

        if ($booking->expires_at->isPast()) {
            return redirect()
                ->route('tickets.index')
                ->with('error', 'Rezervasyon süreniz dolmuş.');
        }

        return view('booking.checkout', compact('booking'));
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
        ->route('tickets.show', $booking)
        ->with('success', 'Rezervasyonunuz başarıyla oluşturuldu.');
}
}
