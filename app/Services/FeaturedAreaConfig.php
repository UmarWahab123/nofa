<?php

namespace App\Services;

use App\Services\AreaDetails\AdventurePark;
use App\Services\AreaDetails\GolfCourse;
use App\Services\AreaDetails\GuestLodge;
use App\Services\AreaDetails\HorseRiding;
use App\Services\AreaDetails\PrivateCorporateEvents;
use App\Services\AreaDetails\SafariTour;

class FeaturedAreaConfig
{
    public static function get_config($key)
    {
        $list = [
            "safari-tours" => SafariTour::get_info(),
            "adventure-park" => AdventurePark::get_info(),
            "guest-lodge" => GuestLodge::get_info(),
            "golf-course" => GolfCourse::get_info(),
            "horse-riding" => HorseRiding::get_info(),
            "private-corporate-events" => PrivateCorporateEvents::get_info(),
        ];
        return $list[$key];
    }
}
