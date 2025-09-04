<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeOption extends Model
{
    protected $table = "time_options";

    protected $fillable = [
        "offer_id",
        "start_time",
        "end_time",
        "description",
        "deleted_at"
    ];
}
