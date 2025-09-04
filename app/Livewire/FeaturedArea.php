<?php

namespace App\Livewire;

use App\Services\FeaturedAreaConfig;
use Livewire\Component;

class FeaturedArea extends Component
{
    public $area, $details;

    public $photos = [
        'https://www.nofaresorts.com/ver/tr/images/africanresortslider/Slider6.jpg',
        'https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e9446d1753e.jpg',
        'https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e940fb9f292.jpg',
        'https://images.unsplash.com/photo-1755018236992-f180f6f6b13d?q=80&w=1035&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'https://images.unsplash.com/photo-1516426122078-c23e76319801?q=80&w=2336&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'https://plus.unsplash.com/premium_photo-1661936361131-c421746dcd0d?q=80&w=1559&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'https://images.unsplash.com/photo-1527073620320-77635188c627?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8c2FmYXJpfGVufDB8fDB8fHww',
        'https://images.unsplash.com/photo-1489493887464-892be6d1daae?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fHNhZmFyaXxlbnwwfHwwfHx8MA%3D%3D',
        'https://images.unsplash.com/photo-1527436553949-ea84cd6cf13c?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fHNhZmFyaXxlbnwwfHwwfHx8MA%3D%3D',
        'https://images.unsplash.com/photo-1518459384564-ecfd8e80721f?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjR8fHNhZmFyaXxlbnwwfHwwfHx8MA%3D%3D'
    ];

    public function mount($slug)
    {
        $this->area = config('app.areas')[$slug];
        $this->details = FeaturedAreaConfig::get_config($this->area["key"]);
    }

    public function render()
    {
        return view('livewire.featured-area')->layout('components.layouts.homepage', [
            "page_title" => trans('meta.title') . " | " . $this->area['title'],
            "header_text_main_color" => $this->details["header_text_main_color"],
            "header_main_logo" => $this->details["header_main_logo"]
        ]);
    }
}
