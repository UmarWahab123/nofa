<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = "settings";

    protected $fillable = [
        "user_id",
        "email",
        "type",
        "value",
        "status", // active, inactive
    ];

    // USE CASES
    // NOTIFICATIONS
    // - newsletter_all -> active
    // - newsletter_special_offers -> active
    // - newsletter_resort_news -> active
    // - newsletter_survey_request_news -> active
    // type -> newsletter, value -> all, status -> active
}
