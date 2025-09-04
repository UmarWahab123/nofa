<?php

namespace App\Livewire;

use App\Models\Offer;
use App\Models\TimeOption;
use Livewire\Component;

class AdminOffers extends Component
{
    public $modal, $offer_id;

    public $offer_details, $timeslots, $blocked_week_days = [];
    public $start_time, $end_time;

    public $name, $description, $price, $minimum_ticket_count, $capacity;

    public function update_modal_state($state, $offer_id)
    {
        $this->modal = $state;
        $this->offer_id = $offer_id;
        $this->offer_details = Offer::where('id', $offer_id)->first();

        if ($state == "availability") {
            $this->timeslots = TimeOption::where('offer_id', $offer_id)
                ->whereNull('deleted_at')->get()->toArray();
            $this->blocked_week_days = explode(",", $this->offer_details->blocked_week_days ?? "");
        }

        if ($state == "details") {
            $this->name = $this->offer_details->name;
            $this->description = $this->offer_details->description;
            $this->price = $this->offer_details->price;
            $this->minimum_ticket_count = $this->offer_details->minimum_ticket_count;
            $this->capacity = $this->offer_details->capacity;
        }
    }

    public function update_offer_details()
    {
        Offer::where('id', $this->offer_details->id)->update([
            "name" =>  $this->name,
            "description" => $this->description,
            "price" => $this->price,
            "minimum_ticket_count" => $this->minimum_ticket_count,
            "capacity" => $this->capacity,
        ]);

        $this->modal = null;
        $this->render();
    }

    public function update_week_days($week_day)
    {
        if (($key = array_search($week_day, $this->blocked_week_days)) !== false) {
            unset($this->blocked_week_days[$key]);
        } else {
            $this->blocked_week_days[] = $week_day;
        }

        Offer::where('id', $this->offer_details->id)->update([
            "blocked_week_days" => implode(",", $this->blocked_week_days)
        ]);
    }

    public function delete_timeslot($timeslot_id)
    {
        TimeOption::where('id', $timeslot_id)->update([
            'deleted_at' => now()
        ]);
        $this->timeslots = TimeOption::where('offer_id', $this->offer_details->id)
            ->whereNull('deleted_at')->get()->toArray();
    }

    public function update_timeslot($index)
    {

        $this->validate([
            "timeslots.$index.start_time" => 'required|date_format:H:i:s|before:timeslots.' . $index . '.end_time',
            "timeslots.$index.end_time" => 'required|date_format:H:i:s|after:timeslots.' . $index . '.start_time',
        ]);

        TimeOption::where('id', $this->timeslots[$index]['id'])
            ->update([
                "start_time" => $this->timeslots[$index]['start_time'],
                "end_time" => $this->timeslots[$index]['end_time'],
            ]);
    }

    public function add_new_timeslot()
    {
        $this->validate([
            'start_time' => 'required|date_format:H:i|before:end_time',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        TimeOption::create([
            "offer_id" => $this->offer_details->id,
            "start_time" => $this->start_time,
            "end_time" => $this->end_time,
        ]);

        $this->start_time = null;
        $this->end_time = null;
        $this->timeslots = TimeOption::where('offer_id', $this->offer_details->id)
            ->whereNull('deleted_at')->get()->toArray();
    }

    public function mount() {}

    public function render()
    {
        $offers = Offer::all();

        return view('livewire.admin-offers', compact('offers'))
            ->layout('components.layouts.admin');
    }
}
