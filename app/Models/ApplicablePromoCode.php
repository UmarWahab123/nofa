<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicablePromoCode extends Model
{
    protected $table = "applicable_promo_codes";

    protected $fillable = [
        "offer_id",
        "promo_code_id",
        "status"
    ];

    public function offer()
    {
        return $this->hasOne('App\Models\Offer', 'id', 'offer_id');
    }
}
