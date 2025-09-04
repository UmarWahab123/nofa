<?php

namespace App\Livewire;

use App\Models\AddOn;
use App\Models\ApplicableAddOn;
use App\Models\Offer;
use Carbon\Carbon;
use Livewire\Component;

class AdminAddOns extends Component
{
    public $modal = false, $mode = "add", $add_on_id;

    public $offers, $selected_offers = [];
    public $title, $description, $price, $charged_per;

    public function add_add_on($state)
    {
        $this->modal = $state;
        $this->mode = "add";

        $this->title = null;
        $this->description = null;
        $this->price = null;
        $this->charged_per = null;
        $this->selected_offers = [];
    }

    public function update_add_on($add_on_id)
    {
        $this->modal = true;
        $this->mode = "edit";

        $this->selected_offers = [];
        $this->add_on_id = $add_on_id;
        $add_on = AddOn::where('id', $add_on_id)->first();

        $this->title = $add_on->title;
        $this->description = $add_on->description;
        $this->price = $add_on->price;
        $this->charged_per = $add_on->charged_per;
        $this->get_applicable_offers($add_on_id);
    }

    public function update_selected_offers($offer_id)
    {
        if (($key = array_search($offer_id, $this->selected_offers)) !== false) {
            unset($this->selected_offers[$key]);
        } else {
            $this->selected_offers[] = $offer_id;
        }
    }

    public function get_applicable_offers($add_on_id)
    {
        $offers =
            ApplicableAddOn::where([
                "add_on_id" => $add_on_id,
            ])->get();

        $this->selected_offers = $offers->pluck('offer_id')->toArray();
    }

    public function save_add_on()
    {
        $this->validate([
            'title' => 'required',
            'price' => 'required',
            'description' => 'required',
            'selected_offers' => 'required|min:1',
            'charged_per' => 'required|in:per_person,per_booking',
        ]);

        $payload = [
            "title" => $this->title,
            "description" => $this->description,
            "price" => $this->price,
            "charged_per" => $this->charged_per
        ];

        if ($this->mode == "add") {
            $add_on = AddOn::create($payload);
            $this->add_on_id = $add_on->id;
        }

        if ($this->mode == "edit") {
            AddOn::where('id', $this->add_on_id)
                ->update($payload);
        }

        ApplicableAddOn::whereIn("offer_id", $this->selected_offers)->where([
            "add_on_id" => $this->add_on_id,
        ])->delete();

        foreach ($this->selected_offers as $offer_id) {
            ApplicableAddOn::create([
                "add_on_id" => $this->add_on_id,
                "offer_id" => $offer_id
            ]);
        }

        $this->render();
        $this->modal = false;
    }

    public function delete_add_on($add_on_id)
    {
        AddOn::where('id', $add_on_id)->update([
            "deleted_at" => now()
        ]);
        $this->modal = false;
    }

    public function mount()
    {
        $this->offers = Offer::all();
    }

    public function render()
    {
        $add_ons = AddOn::whereNull('deleted_at')
            ->with('applicable_offers.offer')
            ->latest()
            ->paginate(10);

        return view('livewire.admin-add-ons', compact('add_ons'))
            ->layout('components.layouts.admin');;
    }
}
