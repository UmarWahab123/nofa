<?php

namespace App\Livewire\Components\Cards;

use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use App\Models\Transaction;
use App\Services\DateTimeExtensions;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class BookingCard extends Component
{
    public $booking;

    public function email_booking_details()
    {
        $transaction = Transaction::where('payment_reference_id', $this->booking->payment_reference)->first();
        $booking = Booking::where('id', $transaction->resource_id)->first();
        $date_info = DateTimeExtensions::format_date_time(
            $booking->booked_on,
            $booking->end_date,
            $booking->time_id
        );
        $booker = Auth::user()->name;
        $email = Auth::user()->email;
        Mail::to($email)->send(new PaymentSuccessMail([
            "booked_by" => $booker,
            "date_and_time" => $date_info['formatted'] ?? "",
            "paid_at" => Carbon::parse($transaction->paid_at)->format('F j, Y'),
            "payment_reference" => $transaction->payment_reference_id,
            "order_reference" => $transaction->order_reference_id,
        ],  json_decode($transaction->invoice, true)));

        $this->dispatch('toast', [
            'title' => 'Success!',
            'text'  => "Invoice for #{$transaction->payment_reference_id} has been sent to {$email}",
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }

    public function render()
    {
        return view('livewire.components.cards.booking-card');
    }
}
