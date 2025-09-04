<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use Carbon\Carbon;
use Livewire\Component;

class AdminBookings extends Component
{

    // FILTERS
    public $booking_duration = null, $search_key = null, $today_only;

    public function search_booking()
    {
        $this->render();
    }

    public function update_status($booking_id, $attendance_status)
    {
        Booking::where('id', $booking_id)->update([
            'attendance_status' => $attendance_status
        ]);
        $this->render();
    }

    public function toggle_filter($type)
    {
        if ('today') {
            $this->today_only = !$this->today_only;
        }
    }

    public function render()
    {

        $bookings = Booking::has('payment');


        $searchKey = $this->search_key;
        if ($searchKey != null) {
            $bookings = $bookings->where(function ($query) use ($searchKey) {
                $query->whereHas('ordered_items', function ($query) use ($searchKey) {
                    $query->where('full_name', 'LIKE', "%{$searchKey}%");
                })->orWhereHas('booked_by', function ($query) use ($searchKey) {
                    $query->where('name', 'LIKE', "%{$searchKey}%");
                });
            });
        }

        if ($this->today_only == true) {
            $bookings = $bookings->whereDate('booked_on', "=", Carbon::now())
                ->orWhere(function ($query) {
                    $query->whereDate('booked_on', "<=", Carbon::now())
                        ->whereDate('end_date', ">=", Carbon::now());
                });
        }

        $bookings = $bookings->with([
            'payment',
            'booked_by',
            'ordered_items'
        ])->paginate(10);

        return view('livewire.admin.admin-bookings', [
            'sample' => 'Sample',
            'bookings' => $bookings,
        ])->layout('components.layouts.admin');
    }
}
