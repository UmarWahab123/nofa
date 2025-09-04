<?php

namespace App\Livewire\Components;

use Livewire\Component;

class RoutedTab extends Component
{
    public $key, $tabs = [];
    public $enable_nav_buttons = true;

    public function render()
    {
        return view('livewire.components.routed-tab');
    }
}
