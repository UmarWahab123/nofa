<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Table extends Component
{
    public $headers, $content = [];

    public function render()
    {
        return view('livewire.components.table');
    }
}
