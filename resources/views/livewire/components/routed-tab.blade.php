<div>

    <div class="bg-gray-100 py-2 px-2 rounded-full border whitespace-nowrap">
        <div id="tab-container"
            class="flex items-center justify-between gap-2 overflow-x-auto scroll-smooth no-scrollbar snap-x snap-mandatory">
            @php
                $icon_color = $iconColor ?? '#000000';
                $active_color = config('app.primary_color');
            @endphp

            @foreach ($tabs as $tab)
                @php
                    $is_active = $key == $tab['key'];
                @endphp

                <div>
                    <a href="{{ $tab['route'] }}" class="inline-block snap-start">
                        <div class="flex items-center gap-2 px-3 py-2 cursor-pointer whitespace-nowrap {{ $is_active ? 'font-bold bg-white rounded-full' : 'rounded-full hover:bg-white' }}"
                            style="color: {{ $is_active ? $active_color : $icon_color }}">
                            @if (!empty($tab['icon']))
                                <span>{!! $tab['icon'] !!}</span>
                            @endif
                            <span>{{ $tab['label'] }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    @if ($enable_nav_buttons)
        <div class="mt-2 flex justify-end gap-2 md:hidden">
            <div id="btn-offers-prev"
                class="rounded-full shadow-xl h-[40px] w-[40px] flex items-center justify-center cursor-pointer border transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </div>
            <div id="btn-offers-next"
                class="rounded-full shadow-xl h-[40px] w-[40px] flex items-center justify-center cursor-pointer border transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </div>
        </div>
    @endif


    <script>
        const container = document.getElementById("tab-container");
        const scrollStep = 300; // Adjust to match card width
        const prevBtn = document.getElementById("btn-offers-prev");
        const nextBtn = document.getElementById("btn-offers-next");

        function updateButtonOpacity() {
            const scrollLeft = container.scrollLeft;
            const maxScrollLeft = container.scrollWidth - container.clientWidth;

            // Left edge
            if (scrollLeft <= 0) {
                prevBtn.classList.add("opacity-25", "pointer-events-none");
            } else {
                prevBtn.classList.remove("opacity-25", "pointer-events-none");
            }

            // Right edge
            if (scrollLeft >= maxScrollLeft - 1) {
                nextBtn.classList.add("opacity-25", "pointer-events-none");
            } else {
                nextBtn.classList.remove("opacity-25", "pointer-events-none");
            }
        }

        // Button click scroll handlers
        prevBtn.addEventListener("click", () => {
            container.scrollBy({
                left: -scrollStep,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener("click", () => {
            container.scrollBy({
                left: scrollStep,
                behavior: 'smooth'
            });
        });

        // Update on scroll
        container.addEventListener("scroll", updateButtonOpacity);

        // Initial check on load
        window.addEventListener("load", updateButtonOpacity);
    </script>
</div>
