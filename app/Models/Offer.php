<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $table = "offers";

    protected $fillable = [
        "area_id",
        "name",
        "description",
        "price",
        "inclusions",
        "exclusions",
        "what_to_bring",
        "check_times",
        "capacity",
        "available_count", // Available count in a day
        "minimum_ticket_count",
        "slug",
        "booking_config",
        "blocked_week_days",
        "pricing_mode", // per_day, per_person
    ];

    public function time_options()
    {
        return $this->hasMany('App\Models\TimeOption', 'offer_id', 'id')
            ->whereNull('deleted_at');
    }
}
