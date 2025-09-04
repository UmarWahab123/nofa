<div class="border p-4 gap-4 flex flex-col lg:flex-row">
    <div class="flex-4 relative h-[240px]! bg-primary/10">
        <div class="absolute -left-[50px] flex top-0 bottom-0 items-center">
            <div class="h-[80px] w-[80px] rounded-full"
                style="background: conic-gradient(white  0deg 180deg, transparent 180deg 360deg);">
            </div>
        </div>
        <div class="absolute -right-[50px] flex top-0 bottom-0 items-center">
            <div class="h-[80px] w-[80px] rounded-full"
                style="background: conic-gradient(transparent 0deg 180deg,  white 180deg 360deg);">
            </div>
        </div>
        <div class="px-[50px] py-4 space-y-4">
            <h2 class="text-primary text-3xl font-bold">{{ $promo_code->code_name }}</h2>
            <p>{{ $promo_code->description }}</p>
            <p>Valid Until: {{ \Carbon\Carbon::parse($promo_code->valid_until)->format('F j, Y') }}</p>
            @if ($promo_code->applicable_to == 'all')
                <p>
                    This promo is available to all offers!
                </p>
            @else
                <div class="relative flex gap-2 flex-wrap">
                    @foreach ($promo_code->applicable_offers->take(3) as $applicable_offer)
                        @php
                            $booking_route = route('bookingForm', [
                                'slug' => $applicable_offer->offer->slug,
                                'promo_code' => $promo_code->code_name,
                            ]);
                        @endphp
                        <a href="{{ $booking_route }}" data-tooltip-target="tooltip-{{ $applicable_offer->id }}"
                            class="bg-secondary px-2 py-1 rounded-md text-sm inline-block max-w-[150px] truncate cursor-pointer">
                            {{ $applicable_offer->offer->name }}
                        </a>
                        <!-- Tooltip -->
                        <div id="tooltip-{{ $applicable_offer->id }}" role="tooltip"
                            class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip">
                            {{ $applicable_offer->offer->name }} (Click to book)
                            <div class="tooltip-arrow" data-popper-arrow></div>
                        </div>
                    @endforeach

                    @php
                        $total = $promo_code->applicable_offers->count();
                    @endphp

                    @if ($total > 3)
                        @php
                            $remainingOffers = $promo_code->applicable_offers->slice(3);
                            $remainingCount = $remainingOffers->count();
                            $tid = "tooltip-more-{$promo_code->id}";
                        @endphp

                        <div class="relative inline-block align-middle">
                            <!-- Trigger -->
                            <button type="button"
                                class="bg-secondary! px-2 py-1 rounded-md text-sm inline-block cursor-pointer focus:outline-none focus:ring"
                                data-hover-tooltip-trigger aria-describedby="{{ $tid }}">
                                +{{ $remainingCount }}
                            </button>

                            <!-- Tooltip (interactive) -->
                            <div id="{{ $tid }}" role="dialog" aria-hidden="true" tabindex="-1"
                                class="absolute z-50 mt-2 w-64 max-w-xs rounded-lg shadow-lg bg-gray-900 text-white text-sm opacity-0 pointer-events-none invisible transition-opacity duration-150"
                                data-hover-tooltip>
                                <div class="p-3">
                                    <p class="mb-2 font-semibold">More applicable offers</p>
                                    <ul class="space-y-3">
                                        @foreach ($remainingOffers as $item)
                                            @php
                                                // Adjust these accessors/route to your actual data shape
                                                $offer = $item->offer ?? $item;
                                                $name = $offer->name ?? 'Unnamed offer';
                                                $booking_route = route('bookingForm', [
                                                    'slug' => $offer->slug,
                                                    'promo_code' => $promo_code->code_name,
                                                ]);
                                            @endphp
                                            <li>
                                                <a href="{{ $booking_route }}"
                                                    class="underline hover:no-underline focus:underline">
                                                    {{ $name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!-- Put this once on the page (after the elements above). No deps needed. -->
                    <script>
                        (function() {
                            const SHOW_CLASS = ["opacity-100", "pointer-events-auto"];
                            const HIDE_CLASS = ["opacity-0", "pointer-events-none", "invisible"];
                            const VISIBLE_REMOVE = ["opacity-0", "pointer-events-none", "invisible"];
                            const VISIBLE_ADD = ["opacity-100", "pointer-events-auto"];

                            function show(tp) {
                                tp.classList.remove(...VISIBLE_REMOVE);
                                // slight next-tick to ensure transition plays when removing 'invisible'
                                requestAnimationFrame(() => tp.classList.add("opacity-100", "pointer-events-auto"));
                            }

                            function hide(tp) {
                                tp.classList.remove(...SHOW_CLASS);
                                tp.classList.add("opacity-0");
                                // wait for fade-out, then make it non-hit-testable
                                setTimeout(() => tp.classList.add("pointer-events-none", "invisible"), 150);
                            }

                            document.querySelectorAll("[data-hover-tooltip-trigger]").forEach((trigger) => {
                                const id = trigger.getAttribute("aria-describedby");
                                const tp = document.getElementById(id);
                                if (!tp) return;

                                let hideTimer;

                                const open = () => {
                                    clearTimeout(hideTimer);
                                    show(tp);
                                };

                                const close = () => {
                                    clearTimeout(hideTimer);
                                    hideTimer = setTimeout(() => hide(tp), 120);
                                };

                                // Hover & focus keep it open
                                trigger.addEventListener("mouseenter", open);
                                trigger.addEventListener("focus", open);
                                trigger.addEventListener("mouseleave", close);
                                trigger.addEventListener("blur", close);

                                // Keep open while hovering INSIDE the tooltip
                                tp.addEventListener("mouseenter", open);
                                tp.addEventListener("mouseleave", close);

                                // Accessibility niceties
                                trigger.addEventListener("keydown", (e) => {
                                    if (e.key === "Escape") close();
                                    if (e.key === "ArrowDown" || e.key === "Enter" || e.key === " ") {
                                        e.preventDefault();
                                        open();
                                        // Move focus to tooltip for keyboard users
                                        tp.focus({
                                            preventScroll: true
                                        });
                                    }
                                });

                                // Click outside to close (optional)
                                document.addEventListener("click", (e) => {
                                    if (!tp.contains(e.target) && !trigger.contains(e.target)) {
                                        close();
                                    }
                                });
                            });
                        })();
                    </script>
                </div>
            @endif
            <x-divider />
            <p class="text-sm opacity-75 italic">
                @if (!empty($promo_code->minimum_booking_amount))
                    <span>Minimum spend of {{ $promo_code->minimum_booking_amount }} SAR</span>
                    @if ($promo_code->condition == 'subscribed_to_newsletter')
                        |
                    @endif
                @endif
                @if ($promo_code->condition == 'subscribed_to_newsletter')
                    <span>
                        For newsletter subscribers only. <x-interactive-span wireClick="subscribe_news_letter"
                            label="Subscribe Now!" />
                    </span>
                    @if ($promo_code->condition == 'new_accounts')
                        |
                    @endif
                @endif
                @if ($promo_code->condition == 'new_accounts')
                    <span>For new accounts only</span>
                @endif
            </p>
        </div>
    </div>
    <div class="flex-1 border flex flex-col items-center justify-center p-8 gap-8">
        @if ($promo_code->promo_type == 'percentage')
            <h2 class="text-primary text-3xl">{{ $promo_code->value }}% Off</h2>
        @endif
        @if ($promo_code->promo_type == 'fixed')
            <h2 class="text-primary text-3xl">{{ $promo_code->value }}SAR Off</h2>
        @endif
        @if ($promo_code->promo_type == 'group_deals')
            <h2 class="text-primary text-3xl text-center">
                Book for {{ $promo_code->group_deals_book_for }}, Pay for {{ $promo_code->group_deals_pay_for }}
            </h2>
        @endif
        <x-form.button label="Copy Code" onclick="copyPromoCode(this)" />
        <script>
            function copyPromoCode(btn) {
                navigator.clipboard.writeText("{{ $promo_code->code_name }}")
                    .then(() => {
                        // Change button text to show success
                        btn.innerText = "Copied!";
                        setTimeout(() => (btn.innerText = "Copy Code"), 2000);
                    })
                    .catch(err => {
                        console.error("Failed to copy: ", err);
                    });
            }
        </script>
    </div>
</div>
