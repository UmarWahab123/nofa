<div>
    <div class="space-y-6 border p-6 rounded-md mb-8">
        <div class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1">
                <h3 class="font-bold text-lg">Promos</h3>
                <p>Track your promo code usage and discover available offers</p>
            </div>
            @php
                $tabs = [
                    [
                        'key' => 'usage-history',
                        'label' => 'Usage History',
                        'route' => route('userDashboard', ['tab' => 'promos', 'promo-tab' => 'usage-history']),
                        'content' => 'user-dashboard.promos.usage-history',
                    ],
                    [
                        'key' => 'available-promos',
                        'route' => route('userDashboard', ['tab' => 'promos', 'promo-tab' => 'available-promos']),
                        'label' => 'Available Promos',
                        'content' => 'user-dashboard.promos.available-promos',
                    ],
                ];

                $tabIndex = collect($tabs)->keyBy('key'); // ['bookings' => [...], 'promos' => [...], ...]
                $tab_content = $tabIndex->get($active_tab);

                $tabIndex = collect($tabs)->keyBy('key'); // ['bookings' => [...], 'promos' => [...], ...]
                $tab_content = $tabIndex->get($active_tab);
            @endphp
            @livewire('components.routed-tab', [
                'key' => $active_tab,
                'tabs' => $tabs,
                'enable_nav_buttons' => false,
            ])
        </div>
        @livewire($tab_content['content'])
    </div>
    <div></div>
</div>
