<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppliedPromoCode extends Model
{
    protected $table = "applied_promo_codes";

    protected $fillable = [
        "booking_id",
        "promo_code_id",
    ];

    public function booking()
    {
        return $this->hasOne('App\Models\Booking', 'id', 'booking_id');
    }

    public function promo()
    {
        return $this->hasOne('App\Models\PromoCode', 'id', 'promo_code_id');
    }

    public function transaction()
    {
        return $this->hasOne('App\Models\Transaction', 'resource_id', 'booking_id')
            ->where([
                'service_type' => 'offer_booking',
                'status' => 'active'
            ])
            ->whereNotNull('paid_at');
    }
}
