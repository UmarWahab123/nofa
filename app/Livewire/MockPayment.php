<?php

namespace App\Livewire;

use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use App\Models\DateTimeStatus;
use App\Models\Offer;
use App\Models\OrderedItem;
use App\Models\Transaction;
use App\Services\DateTimeExtensions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Illuminate\Support\Str;

class MockPayment extends Component
{
    public $order_reference;

    public function pay_booking()
    {
        $transaction = Transaction::where('order_reference_id', $this->order_reference);
        $payment_reference = Str::random(8);
        $paid_at = now();

        $transaction->update([
            'paid_at' => $paid_at,
            'payment_reference_id' => $payment_reference,
        ]);

        $transaction = $transaction->first();

        Booking::where('id', $transaction->resource_id)->update([
            'paid_at' => $paid_at,
            'payment_reference' => $payment_reference
        ]);

        DateTimeStatus::where('booking_id', $transaction->resource_id)
            ->update([
                "mode" => "once",
                "hold_until" => null
            ]);

        if ($transaction->service_type == "offer_booking") {
            $booking_details = Booking::where('id', $transaction->resource_id)->first();
            $order_item = OrderedItem::where('booking_id', $booking_details->id)->first();
            $offer = Offer::where('id', $order_item->offer_id)->first();
        }

        $date_info = DateTimeExtensions::format_date_time(
            $booking_details->booked_on,
            $booking_details->end_date,
            $booking_details->time_id
        );
        $booker = Auth::user()->name;
        $invoice = json_decode($transaction->invoice, true);
        // Mail::to(Auth::user()->email)->send(new PaymentSuccessMail([
        //     "payment_reference" => $transaction->payment_reference_id,
        //     "order_reference" => $this->order_reference,
        //     "date_info" => $date_info,
        //     "booker" => $booker,
        //     "invoice" => $invoice,
        //     "booking_config" => $offer->booking_config,
        //     "offer" => $offer->toArray()
        // ],  json_decode($transaction->invoice, true)));

        return redirect()->route('paymentStatus', [
            'order_reference_id' => $this->order_reference,
            'locale' => app()->getLocale()
        ]);
    }

    public function mount($order_reference_id)
    {
        $this->order_reference = $order_reference_id;
    }

    public function render()
    {
        return view('livewire.mock-payment')->layout('components.layouts.admin');
    }
}
