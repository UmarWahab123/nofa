<?php

namespace App\Livewire\Components;

use App\Models\DateTimeStatus;
use Carbon\Carbon;
use Livewire\Component;

class CalendarManager extends Component
{
    public $currentYear;
    public $currentMonth;
    public $daysInMonth;
    public $startDayOfWeek;
    public $dates = [];
    public $min_date = null;
    public $has_time_slots = false;
    public $selected_date;
    public $status_filter;
    public $card_style;

    public $blockedDates = [];

    public function mount($blocked_dates = [], $min_date = null, $has_time_slots = false, $selected_date = null, $status_filter = [])
    {
        $this->blockedDates = $blocked_dates ?? [];
        $this->min_date = $min_date;
        $this->has_time_slots = $has_time_slots;
        $this->selected_date = $selected_date;
        $this->status_filter = $status_filter;

        $month = null;
        $year = null;

        if (!empty($selected_date)) {
            $date = Carbon::parse($selected_date);
            $month = $date->month;
            $year = $date->year;
        }

        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->get_blocked_dates($this->currentMonth, $this->currentYear);
        $this->generateCalendar();
    }

    public function get_blocked_dates($month, $year)
    {
        if (empty($this->status_filter)) {
            return;
        }

        $month = $month ?? Carbon::now()->month;
        $year = $year ?? Carbon::now()->year;

        $blocked_dates = DateTimeStatus::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where($this->status_filter)
            ->get();

        foreach ($blocked_dates as $blocked_date) {
            $this->blockedDates[] = $blocked_date->date;
        }
    }

    public function selectDate($day, $mode)
    {
        if (empty($day)) {
            return;
        }

        $this->dispatch('dateSelected', [
            'date' => $day,
            'mode' => $mode
        ]);
    }

    public function isDisabled(Carbon $date)
    {
        if (!empty($this->min_date)) {
            return $date->lt($this->min_date);
        }

        return false;
    }

    public function generateCalendar()
    {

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

    public function previousMonth($year = null, $month = null)
    {
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->get_blocked_dates($this->currentMonth, $this->currentYear);
        $this->generateCalendar();
    }

    public function nextMonth($year = null, $month = null)
    {
        $this->currentYear = $year ?? Carbon::now()->year;
        $this->currentMonth = $month ?? Carbon::now()->month;
        $this->get_blocked_dates($this->currentMonth, $this->currentYear);
        $this->generateCalendar();
    }

    public function render()
    {
        return view('livewire.components.calendar-manager');
    }
}
