<?php

namespace App\Livewire;

use App\Models\DateTimeStatus;
use App\Models\Offer;
use App\Models\TimeOption;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Str;

class AdminCalendar extends Component
{
    public $calendar_key = "",
        $blocked_dates,
        $blocked_time_slots,
        $time_slots;

    public $selected_area,
        $selected_offer,
        $selected_date,
        $time_selected,
        $selected_mode;

    public $status_filter = [];

    protected $listeners = ['dateSelected' => 'select_calendar_date'];

    public function select_calendar_date($params)
    {
        $this->selected_date = $params['date'];
        $this->selected_mode = $params['mode'];

        if ($params['mode'] == "block") {
            $this->blocked_dates[] = $params['date'];

            if (str_contains($this->selected_area, "offer")) {
                DateTimeStatus::create([
                    "offer_id" => $this->selected_offer->id,
                    "date" => $this->selected_date,
                    "status" => "disabled",
                    "mode" => "once",
                ]);
                $this->status_filter = [
                    'offer_id' => $this->selected_offer->id,
                    'status' => "disabled"
                ];
                return;
            }

            DateTimeStatus::create([
                "code_name" => $this->selected_area,
                "date" => $this->selected_date,
                "status" => "disabled",
                "mode" => "once",
            ]);
            $this->status_filter = [
                'code_name' => $this->selected_area,
                'status' => "disabled"
            ];
            return;
        }

        if ($params['mode'] == "unblock") {
            if (!empty($this->blocked_dates) && ($key = array_search($this->selected_date, $this->blocked_dates)) !== false) {
                unset($this->blocked_dates[$key]);
            }

            if (str_contains($this->selected_area, "offer")) {
                DateTimeStatus::where([
                    "offer_id" => $this->selected_offer->id,
                    "date" => $this->selected_date,
                ])->delete();
                $this->status_filter = [
                    'offer_id' => $this->selected_offer->id,
                    'status' => "disabled"
                ];
            }

            DateTimeStatus::where([
                "code_name" => $this->selected_area,
                "date" => $this->selected_date,
            ])->delete();
            $this->status_filter = [
                'code_name' => $this->selected_area,
                'status' => "disabled"
            ];
        }

        if ($params['mode'] == "manage_timeslots") {
            $this->blocked_time_slots =
                DateTimeStatus::whereIn('time_option_id', $this->time_slots->pluck('id'))
                ->whereDate('date', $this->selected_date)
                ->where('status', 'disabled')
                ->get()->pluck('time_option_id')->toArray();
        }

        $this->calendar_key = Str::random(8);
    }

    public function block_time($time_slot_id)
    {
        $record = DateTimeStatus::where([
            "time_option_id" => $time_slot_id,
            "date" => $this->selected_date,
            "status" => "disabled",
        ])->first();

        if (!empty($record)) {
            DateTimeStatus::where('id', $record->id)->delete();
            if (($key = array_search($time_slot_id, $this->blocked_time_slots)) !== false) {
                unset($this->blocked_time_slots[$key]);
            }
        } else {
            DateTimeStatus::create([
                "time_option_id" => $time_slot_id,
                "date" => $this->selected_date,
                "status" => "disabled",
                "mode" => "once",
            ]);
            $this->blocked_time_slots[] = $time_slot_id;
        }
    }

    public function select_area($area_id)
    {
        $this->selected_area = $area_id;
        $this->selected_date = null;

        if (str_contains($area_id, "offer")) {
            $offer_id = explode(":", $area_id);
            $this->selected_offer = Offer::where('id', $offer_id[1])->first();
            $this->time_slots = TimeOption::where('offer_id', $this->selected_offer->id)
                ->whereNull('deleted_at')->get();
            $this->status_filter['offer_id'] = $offer_id[1];
            return;
        }

        $this->status_filter['code_name'] = $area_id;
    }

    public function render()
    {
        $options = [
            [
                "value" => "entire_nofa",
                "label" => trans('admin.entire_nofa_resort'),
            ]
        ];

        $offers = Offer::all();

        foreach ($offers as $offer) {
            $options[] = [
                "value" => "offer:" . $offer->id,
                "label" => $offer->name,
            ];
        }

        return view('livewire.admin-calendar', compact('options'))
            ->layout('components.layouts.admin');
    }
}
