<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = "bookings";

    protected $fillable = [
        "user_id",
        "payment_reference",
        "status",
        "paid_at",
        "cancelled_at",
        "refunded_at",
        "booked_on",
        "end_date",
        "time_id",
    ];

    public function payment()
    {
        return $this->hasOne('App\Models\Transaction', 'payment_reference_id', 'payment_reference')
            ->whereNotNull('paid_at');
    }

    public function booked_by()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }

    public function ordered_items()
    {
        return $this->hasMany('App\Models\OrderedItem', 'booking_id', 'id');
    }
}
