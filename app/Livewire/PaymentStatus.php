<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;

class PaymentStatus extends Component
{
    public $status = "";
    public $transaction_info;
    public $order_reference;

    public function generate_payment_url()
    {
        // if ($this->transaction_info->transaction_type == "room_booking") {
        //     $booking_info = Booking::where([
        //         'id' => $this->transaction_info->resource_id
        //     ])->first();

        //     $room_info = Room::where('id', $booking_info->room_id)->first();
        // }

        // $result = PaymentAPI::generate_checkout_url(
        //     $this->transaction_info->order_reference,
        //     $this->transaction_info->amount,
        //     $booking_info->toArray(),
        //     [
        //         "description" => $room_info->name . ". " . $room_info->description
        //     ],
        //     app()->getLocale()
        // );

        // if ($result['success']) {
        //     Transaction::where('order_reference', $this->transaction_info->order_reference)
        //         ->update([
        //             'payment_reference' => $result['transaction_no']
        //         ]);

        //     return redirect()->away($result['checkout_url']);
        // }

        // return abort(500);
    }

    public function mount($order_reference_id)
    {
        $this->order_reference = $order_reference_id;
        $transaction = Transaction::where('order_reference_id', $order_reference_id);

        $transaction_exists = $transaction->exists();
        if (!$transaction_exists) {
            $this->status = "DOES_NOT_EXIST";
            return;
        }

        $is_paid = Transaction::where('order_reference_id', $order_reference_id)
            ->whereNotNull('paid_at');
        if ($is_paid->exists()) {
            $this->status = "PAID";
            $this->transaction_info = $is_paid->first();
            return;
        }

        $hold_booking = $transaction->first();
        $isOlderThanTwoHours = Carbon::parse($hold_booking->created_at)->addHours(2)->isPast();
        if ($isOlderThanTwoHours) {
            $this->status = "EXPIRED";
            return;
        }

        $this->transaction_info = $hold_booking;
        $this->status = "WAITING";
    }

    public function render()
    {
        return view('livewire.payment-status')->layout('components.layouts.homepage');
    }
}
