<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayBookingRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function pay(PayBookingRequest $request, Booking $booking)
    {
        DB::transaction(function () use ($request, $booking) {
            // çift tıklamada iki kez ödeme alınmasın
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            abort_unless(
                $booking->status === 'pending' && $booking->expires_at?->isFuture(),
                422,
                'Bu rezervasyon için ödeme yapılamaz.'
            );

            $amount = $booking->totalPrice();

            $booking->update([
                'status'      => 'paid',
                'total_price' => $amount,
            ]);

            Payment::create([
                'booking_id'     => $booking->id,
                'method'         => $request->validated('payment_method'),
                'amount'         => $amount,
                'status'         => 'paid',
                'transaction_id' => (string) Str::uuid(),
                'paid_at'        => now(),
            ]);
        });

        return redirect()->route('bookings.success', compact('booking'));
    }
}
