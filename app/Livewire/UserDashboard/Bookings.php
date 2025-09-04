<?php

namespace App\Livewire\UserDashboard;

use App\Mail\ConfirmCancellationMail;
use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Bookings extends Component
{

    public function cancel_booking($booking_id)
    {
        $booking = Booking::where('id', $booking_id)->first();

        $givenTime = Carbon::parse($booking->booked_on);
        $now = Carbon::now();
        $hoursRemaining = $now->diffInHours($givenTime);

        if ($hoursRemaining < 24) {
            return $this->addError('general_error', trans('landing.cancellation_ineligible'));
        }

        Booking::where('id', $booking->id)->update(
            [
                'cancelled_at' => now()
            ]
        );

        // TODO:: INSERT PAYMENT GATEWAY REFUND HERE

        if (env('APP_ENV') != 'local') {
            Mail::to(Auth::user()->email)->send(new ConfirmCancellationMail([
                "payment_reference" => $booking->payment_reference
            ]));
        }

        $this->render();
    }

    public function render()
    {
        $bookings = Booking::where('user_id', Auth::user()->id)
            ->has('payment')
            ->with('payment')
            ->with('ordered_items.offer')
            ->latest()->paginate(10);
            // dd($bookings);

        return view('livewire.user-dashboard.bookings', [
            'bookings' => $bookings
        ]);
    }
}
