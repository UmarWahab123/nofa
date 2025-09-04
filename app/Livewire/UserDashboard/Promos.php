<?php

namespace App\Livewire\UserDashboard;

use Livewire\Component;

class Promos extends Component
{
    public $active_tab = "usage-history";

    public function mount()
    {
        $this->active_tab = request()->query('promo-tab') ?? "usage-history";
    }

    public function render()
    {
        return view('livewire.user-dashboard.promos');
    }
}
