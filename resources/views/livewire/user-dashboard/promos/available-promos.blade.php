<div class="space-y-4">
    @foreach ($promo_codes as $promo_code)
        @livewire('components.cards.promo-card', [
            'promo_code' => $promo_code,
        ])
    @endforeach
</div>
