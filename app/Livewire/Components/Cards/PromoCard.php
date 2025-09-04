<?php

namespace App\Livewire\Components\Cards;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PromoCard extends Component
{
    public $promo_code;

    public function subscribe_news_letter()
    {
        Setting::UpdateOrCreate([
            "email" => Auth::user()->email,
            "type" => "newsletter",
            "value" => "all",
        ], [
            "email" => Auth::user()->email,
            "type" => "newsletter",
            "value" => "all",
            "status" => "active"
        ]);

        $this->dispatch('toast', [
            'title' => 'Success!',
            'text'  => 'You have successfully subscribed to our newsletter!',
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }


    public function render()
    {
        return view('livewire.components.cards.promo-card');
    }
}
