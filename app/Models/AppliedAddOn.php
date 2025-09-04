<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppliedAddOn extends Model
{
    protected $table = "applied_add_ons";

    protected $fillable = [
        "ordered_item_id",
        "add_on_id",
        "booking_id"
    ];
}
