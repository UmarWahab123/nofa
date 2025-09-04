<?php

namespace App\Livewire;

use App\Models\Offer;
use App\Models\Setting;
use Livewire\Component;

class Homepage extends Component
{
    public $newsletter_email;

    public function subscribe_newsletter()
    {

        $this->validate([
            'newsletter_email' => 'required|email'
        ]);

        Setting::UpdateOrCreate([
            "email" => $this->newsletter_email,
            "type" => "newsletter",
            "value" => "all",
        ], [
            "email" => $this->newsletter_email,
            "type" => "newsletter",
            "value" => "all",
        ]);

        $this->newsletter_email = "";
        $this->dispatch('toast', [
            'title' => 'Success!',
            'text'  => 'You have successfully subscribed to our newsletter!',
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }

    public function render()
    {
        $offers = Offer::all();

        return view('livewire.homepage', [
            'offers' => $offers
        ])->layout('components.layouts.homepage');
    }
}
