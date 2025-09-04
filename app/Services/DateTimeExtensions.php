<?php

namespace App\Services;

use App\Models\TimeOption;
use Carbon\Carbon;

class DateTimeExtensions
{

    public static $days_of_week = [
        0 => 'sun',
        1 => 'mon',
        2 => 'tue',
        3 => 'wed',
        4 => 'thu',
        5 => 'fri',
        6 => 'sat',
    ];

    public static function format_date_time($startDate, $endDate = null, $time_id = null)
    {

        $startDate = Carbon::parse($startDate)->format('F j, Y');
        $parsedMessage = $startDate;

        if (!empty($endDate)) {
            $endDate = Carbon::parse($endDate)->format('F j, Y');
            $parsedMessage = $startDate . " " . trans('generic.to') . " " .  $endDate;
        }

        if ($time_id == "standard_check_in_out") {
            $time = "02:30PM to 12:00PM (" . trans('mail.payment_success.standard_check_in_out') . ")";
            $parsedMessage = $parsedMessage . " | " .  $time;
        } else if (!empty($time_id)) {
            $time_info = TimeOption::where('id', $time_id)->first();
            $start_time = date('g:i A', strtotime($time_info->start_time));
            $end_time = date('g:i A', strtotime($time_info->end_time));
            $parsedMessage = $parsedMessage . " | " .  $start_time . " - " . $end_time;
        }

        return [
            "formatted" => $parsedMessage
        ];
    }

    public static function isValidDateFormat($date, $format = 'Y-m-d')
    {
        try {
            $parsedDate = Carbon::createFromFormat($format, $date);
            return $parsedDate && $parsedDate->format($format) === $date;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function get_range_dates($startDate, $endDate)
    {
        $dates = collect();
        $currentDate = Carbon::parse($startDate);
        while ($currentDate->lte(Carbon::parse($endDate))) {
            $dates->push($currentDate->format('Y-m-d'));
            $currentDate->addDay();
        }
        return $dates->all();
    }
}
