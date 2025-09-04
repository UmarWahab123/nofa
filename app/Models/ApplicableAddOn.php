<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicableAddOn extends Model
{
    protected $table = "applicable_add_ons";

    protected $fillable = [
        "add_on_id",
        "offer_id"
    ];

    public function add_on()
    {
        return $this->hasOne('App\Models\AddOn', 'id', 'add_on_id');
    }

    public function offer()
    {
        return $this->hasOne('App\Models\Offer', 'id', 'offer_id');
    }
}
