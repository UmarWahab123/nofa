<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderedItem extends Model
{
    protected $table = "ordered_items";

    protected $fillable = [
        "booking_id",
        "offer_id",
        "area_id",
        "full_name",
        "age_group",
        "gender",
        "price_atm"
    ];

    public function offer()
    {
        return $this->hasOne('App\Models\Offer', 'id', 'offer_id');
    }
}
