<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Model
{
    protected $table = "contact_information";

    protected $fillable = [
        "full_name",
        "phone_number",
        "email_address",
        "nationality",
        "id_number",
        "booking_id",
        "user_id"
    ];
}
