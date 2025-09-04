<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = "transactions";

    protected $fillable = [
        "payment_reference_id",
        "order_reference_id",
        "resource_id",
        "service_type",
        "payment_gateway",
        "status",
        "paid_at",
        "amount",
        "amount_before_vat",
        "transactor_id",
        "invoice" // This will be a hard copy of the transaction, it must not be changed
    ];

    public function booking_info()
    {
        return $this->hasOne('App\Models\Booking', 'id', 'resource_id');
    }

    public function applied_promo()
    {
        return $this->hasOne('App\Models\AppliedPromoCode', 'booking_id', 'resource_id');
    }
}
