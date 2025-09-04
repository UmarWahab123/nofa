<?php

namespace App\Livewire\Components;

use App\Models\DateTimeStatus;
use App\Services\DateTimeExtensions;
use Carbon\Carbon;
use Livewire\Component;

class Calendar extends Component
{
    public $currentYear;
    public $currentMonth;
    public $daysInMonth;
    public $startDayOfWeek;
    public $booking_config;
    public $dates = [];
    public $start_date = null, $end_date = null;

    public $minDate = null;

    public $blocked_week_days;
    public $booked_day_count = [];
    public $blockedDates = [];
    public $dateRange = [];

    public $date_status_params;
    public $available_count;

    public function mount($start_date = null, $end_date = null, $minDate = null, $booking_config, $date_status_params = [], $blocked_week_days = "", $available_count = 1)
    {
        $this->minDate = $minDate;
        $this->booking_config = $booking_config;

        $this->start_date = $start_date;
        $this->end_date = $end_date;

        $this->date_status_params = $date_status_params;

        $month = null;
        $year = null;

        $this->available_count = $available_count;

        if (!empty($blocked_week_days)) {
            $this->blocked_week_days = explode(",", $blocked_week_days);
        }

        if (!empty($start_date) && empty($end_date)) {
            $this->dateRange = [$start_date];
        }

        if (!empty($start_date) && !empty($end_date)) {
            $this->dateRange = $this->generateDateRange($start_date, $end_date);
        }

        if (!empty($start_date)) {
            $date = Carbon::parse($start_date);
            $month = $date->month;
            $year = $date->year;
        }

        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->generateCalendar();
    }

    public function getBlockedDates($month)
    {
        $offer_id = $this->date_status_params["offer_id"] ?? null;

        $dates_status_with_codename = DateTimeStatus::where(function ($query) use ($offer_id) {
            $query->whereIn("code_name", ["entire_nofa"]);
            if (!empty($offer_id)) {
                $query->orWhere("offer_id", $offer_id);
            }
        })
            ->whereIn('status', ['disabled'])
            ->whereMonth('date', $month)
            ->get();

        foreach ($dates_status_with_codename as $date_status) {
            $this->blockedDates[] = $date_status->date;
        }

        // This will be done to offers with no timeslots. Availability will be categorized by timeslots
        if (in_array($this->booking_config, ['ranged_date_check_in_out'])) {
            $dates_status = DateTimeStatus::where($this->date_status_params)
                ->whereMonth('date', $month)
                ->whereNull('time_option_id')
                ->whereNot('mode', 'hold')
                ->where('status', 'booked')
                ->get();

            $dates_status_hold = DateTimeStatus::where($this->date_status_params)
                ->whereMonth('date', $month)
                ->where('mode', 'hold')
                ->where('status', 'booked')
                ->where('hold_until', '>', Carbon::now())
                ->get();

            $dates_status = $dates_status
                ->merge($dates_status_hold ?? []);

            foreach ($dates_status as $date_status) {
                $booked_count = ($this->booked_day_count[$date_status->date] ?? 0);
                $this->booked_day_count[$date_status->date] = $booked_count + 1;

                if ($this->booked_day_count[$date_status->date] >= $this->available_count) {
                    $this->blockedDates[] = $date_status->date;
                }
            }
        }
    }

    public function isDisabled(Carbon $date)
    {
        if (in_array($date->format('Y-m-d'), $this->blockedDates)) {
            return true;
        }

        if (!empty($this->blocked_week_days) && in_array(DateTimeExtensions::$days_of_week[$date->dayOfWeek], $this->blocked_week_days)) {
            $this->blockedDates[] = $date->format('Y-m-d');
            return true;
        }

        if (!empty($this->minDate)) {
            return $date->lt($this->minDate);
        }
    }

    public function generateDateRange($startDate, $endDate)
    {
        $dates = collect();
        $currentDate = Carbon::parse($startDate);

        while ($currentDate->lte(Carbon::parse($endDate))) {
            $dates->push($currentDate->format('Y-m-d'));
            $currentDate->addDay();
        }

        $ranges = $dates->all();
        $range = [];
        foreach ($ranges as $index => $date) {
            $position = "middle";

            if ($index == 0) $position = "start";
            if (count($ranges) - 1  == $index) $position = "end";

            $range[$date] = [
                "position" => $position,
                "date" => $date
            ];
        }
        return $range;
    }

    public function generateCalendar()
    {
        $this->getBlockedDates($this->currentMonth);


        $firstDayOfMonth = Carbon::create($this->currentYear, $this->currentMonth, 1);
        $this->daysInMonth = $firstDayOfMonth->daysInMonth;
        $this->startDayOfWeek = $firstDayOfMonth->dayOfWeek;

        $prevMonth = $firstDayOfMonth->copy()->subMonth();
        $nextMonth = $firstDayOfMonth->copy()->addMonth();

        $prevDays = [];
        $nextDays = [];
        $currentDays = [];

        // Previous month's dates to fill empty slots at the start
        $daysInPrevMonth = $prevMonth->daysInMonth;
        for ($i = $this->startDayOfWeek - 1; $i >= 0; $i--) {
            $date = $prevMonth->copy()->day($daysInPrevMonth - $i);
            $prevDays[] = [
                'date' => $daysInPrevMonth - $i,
                'month' => 'prev',
                'fullDate' => $date->toDateString(),
                'isDisabled' => $this->isDisabled($date)
            ];
        }

        // Current month's dates
        for ($i = 1; $i <= $this->daysInMonth; $i++) {
            $date = $firstDayOfMonth->copy()->day($i);
            $currentDays[] = [
                'date' => $i,
                'month' => 'current',
                'fullDate' => $date->toDateString(),
                'isDisabled' => $this->isDisabled($date)
            ];
        }

        // Next month's dates to fill remaining slots
        $remainingDays = 42 - (count($prevDays) + count($currentDays)); // 6x7 grid (42 days)
        for ($i = 1; $i <= $remainingDays; $i++) {
            $date = $firstDayOfMonth->copy()->day($i);
            $nextDays[] = [
                'date' => $i,
                'month' => 'next',
                'fullDate' => $nextMonth->copy()->day($i)->toDateString(),
                'isDisabled' => $this->isDisabled($date)
            ];
        }

        // Merge all dates into one array
        $this->dates = array_merge($prevDays, $currentDays, $nextDays);
    }

    public function selectDate($day)
    {
        if (empty($day)) {
            return;
        }

        if (!empty($this->start_date) && in_array($this->booking_config, ['ranged_date_check_in_out'])) {
            $this->dispatch('dateSelected', [
                'date' => $day,
                "for" => "end_date",
                "blocked_dates" => $this->blockedDates
            ]);
            return;
        }
        $this->dispatch('dateSelected', ['date' => $day]);
    }

    public function previousMonth($year = null, $month = null)
    {
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->generateCalendar();
        // $this->currentMonth--;
        // if ($this->currentMonth < 1) {
        //     $this->currentMonth = 12;
        //     $this->currentYear--;
        // }
        // $this->generateCalendar();
    }

    public function nextMonth($year = null, $month = null)
    {
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->generateCalendar();
        // $this->currentMonth++;
        // if ($this->currentMonth > 12) {
        //     $this->currentMonth = 1;
        //     $this->currentYear++;
        // }
        // $this->generateCalendar();
    }

    public function render()
    {
        return view('livewire.components.calendar');
    }
}
