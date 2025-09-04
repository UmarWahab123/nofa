<?php

namespace App\Livewire\Booking;

use App\Models\Booking;
use App\Models\Transaction;
use App\Models\User;
use Livewire\Component;

class BookingDetails extends Component
{
    public $booking, $transaction, $booker;

    public function mount($order_reference)
    {
        // TODO:: MAKE SURE TO VALIDATE HERE

        $this->transaction = Transaction::where('order_reference_id', $order_reference)->first();
        if (empty($this->transaction)) {
            abort(404);
        }
        $this->booking = Booking::where('id', $this->transaction->resource_id)->first();
        $this->booker = User::where('id', $this->transaction->transactor_id)->first();
    }

    public function render()
    {
        return view('livewire.booking.booking-details')->layout('components.layouts.homepage', [
            "page_title" => "Nofa Resorts | #" . $this->transaction->payment_reference_id,
            "header_text_main_color" => "#000000",
            "header_main_logo" => "/images/logo-black-fit.png"
        ]);
    }
}
