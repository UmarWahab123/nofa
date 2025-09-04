<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $table = "promo_codes";

    protected $fillable = [
        "code_name",
        "value",
        "valid_until",
        "description",
        "applicable_to", // selected, all,
        "status",

        "universal_usage_limit",
        "minimum_booking_amount",
        "is_stackable",
        "promo_type", // percentage, fixed, group_deals
        "condition" // none, new_accounts, subscribed_to_newsletter
    ];

    public function applicable_offers()
    {
        return $this->hasMany('App\Models\ApplicablePromoCode', 'promo_code_id', 'id');
    }
}


// TEST CASES --------
// PERCENTAGE
// FIXED
// GROUP DEALS
// NEW_ACCOUNTS
// SUBSCRIBED TO NEWSLETTER
// IS STACKABLE
// LIMIT
// MINIMUM BOOKING AMOUNT