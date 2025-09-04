<?php

namespace App\Livewire;

use App\Mail\ConfirmCancellationMail;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class UserDashboard extends Component
{
    public $active_tab;

    public function mount($tab)
    {
        $this->active_tab = $tab;
    }

    public function render()
    {
        return view('livewire.user-dashboard', [])->layout('components.layouts.homepage', [
            "page_title" => "Nofa Resorts | Sign In",
            "header_text_main_color" => "#000000",
            "header_main_logo" => "/images/logo-black-fit.png"
        ]);
    }
}
