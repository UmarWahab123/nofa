<?php

namespace App\Livewire\UserDashboard\Promos;

use App\Models\PromoCode;
use Livewire\Component;

class AvailablePromos extends Component
{
    public function render()
    {
        $promo_codes = PromoCode::where('status', 'active')
            ->with('applicable_offers.offer')
            ->latest()
            ->paginate(10);

        return view(
            'livewire.user-dashboard.promos.available-promos',
            [
                'promo_codes' => $promo_codes
            ]
        );
    }
}
