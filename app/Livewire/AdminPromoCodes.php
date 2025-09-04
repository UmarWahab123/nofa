<?php

namespace App\Livewire;

use App\Models\ApplicablePromoCode;
use App\Models\Offer;
use App\Models\PromoCode;
use Carbon\Carbon;
use Livewire\Component;

class AdminPromoCodes extends Component
{

    public $modal = false, $mode = "add";
    public $promo_code_id, $code_name, $value, $valid_until, $applicable_to = 'all', $selected_offers = [];
    public $offers;

    public function update_modal_state($state)
    {
        $this->modal = $state;
        $this->mode = "add";

        $this->promo_code_id = null;
        $this->code_name = null;
        $this->value = null;
        $this->valid_until = null;
        $this->applicable_to = 'all';
    }

    public function get_applicable_promo_offers($promo_code_id)
    {
        $offers =
            ApplicablePromoCode::where([
                "promo_code_id" =>  $promo_code_id,
                "status" => "active"
            ])->get();

        $this->selected_offers = $offers->pluck('offer_id')->toArray();
    }

    public function update_promo_code($promo_code_id)
    {
        $this->modal = true;
        $this->mode = "edit";
        $promo_code = PromoCode::where('id', $promo_code_id)->first();

        $this->promo_code_id = $promo_code->id;
        $this->code_name = $promo_code->code_name;
        $this->value = $promo_code->value;
        $this->valid_until = Carbon::createFromFormat('Y-m-d H:i:s', $promo_code->valid_until)->startOfDay()->format('m/d/Y');
        $this->applicable_to = $promo_code->applicable_to;

        if ($promo_code->applicable_to == "selected") {
            $this->get_applicable_promo_offers($promo_code->id);
        }
    }

    public function update_selected_offers($offer_id)
    {
        if (($key = array_search($offer_id, $this->selected_offers)) !== false) {
            unset($this->selected_offers[$key]);
        } else {
            $this->selected_offers[] = $offer_id;
        }
    }

    public function update_valid_until($value)
    {
        $this->valid_until = $value;
    }

    public function update_applicable_to($value)
    {
        $this->applicable_to = $value;

        if ($value == "selected") {
            $this->get_applicable_promo_offers($this->promo_code_id);
        }
    }


    public function save_promo_code()
    {
        $this->validate([
            'code_name' => 'required',
            'value' => 'required|integer',
            'valid_until' => 'required|date',
            'applicable_to' => 'required|in:all,selected'
        ]);

        $payload = [
            "code_name" => $this->code_name,
            "value" => $this->value,
            "valid_until" => Carbon::createFromFormat('m/d/Y', $this->valid_until)->startOfDay()->format('Y-m-d H:i:s'),
            "applicable_to" => $this->applicable_to, // selected, all,
            "status" => "active"
        ];

        if ($this->mode == "add") {
            $promo_code = PromoCode::create($payload);
            $this->promo_code_id = $promo_code->id;
        }

        if ($this->mode == "edit") {
            PromoCode::where('id', $this->promo_code_id)
                ->update($payload);
        }

        if ($this->applicable_to == 'selected') {
            ApplicablePromoCode::whereIn("offer_id", $this->selected_offers)->where([
                "promo_code_id" => $this->promo_code_id,
            ])->delete();

            foreach ($this->selected_offers as $offer_id) {
                ApplicablePromoCode::create([
                    "offer_id" => $offer_id,
                    "promo_code_id" => $this->promo_code_id,
                    "status" => "active"
                ]);
            }
        }

        $this->render();
        $this->modal = false;
    }

    public function mount()
    {
        $this->offers = Offer::all();
    }

    public function render()
    {
        $promo_codes = PromoCode::where('status', 'active')
            ->latest()
            ->paginate(10);

        return view('livewire.admin-promo-codes', compact('promo_codes'))
            ->layout('components.layouts.admin');
    }
}
