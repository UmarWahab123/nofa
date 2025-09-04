<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddOn extends Model
{
    protected $table = "add_ons";

    protected $fillable = [
        "area_id",
        "title",
        "description",
        "price",
        "deleted_at",
        "charged_per" // per_person, per_booking
    ];

    public function applicable_offers()
    {
        return $this->hasMany('App\Models\ApplicableAddOn', 'add_on_id', 'id');
    }
}
