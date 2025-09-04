<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DateTimeStatus extends Model
{
    protected $table = "date_time_statuses";

    protected $fillable = [
        "offer_id",
        "time_option_id",
        "booking_id",
        "code_name", // entire_nofa
        "date",
        "status", // disabled, booked, booked_check_in, booked_check_out
        "mode", // once | repeat | hold
        "hold_until"
    ];
}

// code_name - for areas that will not have IDs


// [DONE] Use for blocked dates
// [DONE] Use to determine the booked dates in an accommodation
// [DONE] MOVED TO OFFERS TABLE: Use to block a day of the week
// [DONE] Use to count how many slots occupied in a day
// [DONE] DateTimeStatus::create
// [DONE] Use to check hold bookings
// [DONE] Use for blocked time slots

 // Validate booking
