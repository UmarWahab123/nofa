<main class="relative" x-data="{ menu: '' }">
    @php
        $hero = 'homepage-heros.' . $this->area['key'];
    @endphp
    <x-dynamic-component :component="$hero" />
    <section class="flex items-center flex-col lg:flex-row p-12 gap-8">
        <div class="flex-1 relative">
            <img src="{{ $details['sub_feature_photo'] }}" width="490px" class="object-contain">
            <div class="absolute bottom-[0px] left-[0px]">
                <div class="relative">
                    <svg width="160" height="160" viewBox="0 0 196 195" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M84.9524 11.9032C87.019 -3.28701 108.981 -3.28701 111.048 11.9032C112.581 23.1768 126.727 27.3302 134.112 18.6755C144.063 7.01393 162.538 18.8874 156.064 32.7836C151.26 43.0967 160.914 54.2383 171.806 50.9502C186.482 46.5198 195.605 66.4971 182.646 74.6872C173.029 80.7656 175.127 95.3578 186.067 98.4804C200.809 102.688 197.683 124.426 182.353 124.31C170.976 124.224 164.852 137.634 172.368 146.176C182.494 157.685 168.112 174.283 155.279 165.897C145.755 159.673 133.353 167.644 135.057 178.893C137.354 194.05 116.281 200.237 110.019 186.245C105.371 175.86 90.6288 175.86 85.981 186.245C79.7186 200.237 58.6463 194.05 60.9429 178.893C62.6474 167.644 50.2454 159.673 40.721 165.897C27.8876 174.283 13.5056 157.685 23.6323 146.176C31.1479 137.634 25.0237 124.224 13.6466 124.31C-1.68314 124.426 -4.80863 102.688 9.93285 98.4804C20.8734 95.3578 22.9715 80.7656 13.3538 74.6872C0.394798 66.4971 9.5181 46.5198 24.1941 50.9502C35.0861 54.2383 44.7403 43.0967 39.9356 32.7836C33.4617 18.8874 51.9372 7.01394 61.8882 18.6755C69.2735 27.3302 83.4187 23.1768 84.9524 11.9032Z"
                            fill="{{ $details['sub_feature_price_bg_color'] }}" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div style="color: {{ $details['sub_feature_price_color'] }}">
                            <p class="text-sm">From</p>
                            <p><span class="font-bold text-3xl">{{ $details['sub_feature_price'] }}</span> SAR
                            </p>
                            <p class="text-right text-sm">{{ $details['sub_feature_price_terms'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 space-y-4">
            <h2 class="text-[{{ $details['sub_feature_price_bg_color'] }}] text-2xl leading-relaxed">
                {{ $details['sub_feature_title'] }}
            </h2>
            <p class="text-xl leading-relaxed opacity-75">
                {!! $details['sub_feature_description'] !!}
            </p>
        </div>
    </section>
    <section id="peek-images" class="grid grid-cols-1 lg:grid-cols-3 gap-3 px-12 my-12">
        @foreach ($photos as $index => $photo)
            <div class="cursor-pointer col-span-1 relative {{ $index < 3 ? 'block' : 'hidden' }}">
                <img src="{{ $photo }}" width="100%" class="rounded-xl h-[250px]! object-cover" />
                @if ($index == 2)
                    <div @click="menu = 'photo_gallery'"
                        class="absolute inset-0 flex items-center justify-center bg-black/70 rounded-xl">
                        <h4 class="text-3xl text-white font-bold">+{{ count($photos) - 2 }} Photos</h4>
                    </div>
                @endif
            </div>
        @endforeach
    </section>
    <x-dropdown dropdownId="photo_gallery"
        class="fixed top-0 left-0 h-[100vh] w-[100vw] z-50 bg-white overflow-y-scroll" overrideClass="1">
        <div class="px-12 my-12">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl">{{ $area['title'] }}</h2>
                <div @click="menu = ''" class="cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                        color="#000000" fill="none">
                        <path d="M18 6L6.00081 17.9992M17.9992 18L6 6.00085" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
            <div id="images" class="grid grid-cols-1 lg:grid-cols-3 gap-3">
                @foreach ($photos as $index => $photo)
                    <div class="col-span-1 relative aspect-square">
                        <img src="{{ $photo }}" class="w-full h-full object-cover" />
                    </div>
                @endforeach
            </div>
        </div>
    </x-dropdown>
    <section class="gap-2">
        <div class="p-4 lg:p-12 flex flex-col items-center">
            <h2 class="text-2xl text-center text-[#8C7230]">{{ $details['features_title'] }}</h2>
            <p class="text-xl text-center max-w-200 opacity-75">{{ $details['features_description'] }}</p>
        </div>

        <div class="flex items-center flex-col lg:flex-row gap-8">
            @php
                $features = $details['feature_list'];
            @endphp

            <div class="flex-1 space-y-4 px-12">
                @foreach ($features as $feature)
                    <div class="flex items-center gap-3">
                        <div class="rounded-full p-2 h-[48px] w-[48px] flex items-center justify-center"
                            style="background-color: {{ $details['accent_color'] }}">
                            {!! $feature['icon'] !!}
                        </div>
                        <p>{{ $feature['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="relative flex-1 overflow-hidden">
                <img src="{{ $details['features_bg'] }}" />
                <img src="{{ $details['features_img'] }}"
                    class="absolute object-contain h-[1500px]! -bottom-[600px]" />
            </div>
        </div>
    </section>
    <section class="overflow-x-hidden">
        <div class="relative">
            <div>
                <div class="relative w-[100%] h-[400px]">
                    <img src="{{ $details['call_to_action_img'] }}" class="w-full h-full object-cover safari-clip" />
                    <div class="absolute inset-0 opacity-75 safari-clip"
                        style="background-color: {{ $details['accent_color'] }}"></div>
                </div>
                <style>
                    .safari-clip {
                        -webkit-mask-image: url("{{ $details['call_to_action_bg'] }}");
                        -webkit-mask-repeat: no-repeat;
                        -webkit-mask-size: cover;
                        -webkit-mask-position: center;

                        mask-image: url("{{ $details['call_to_action_bg'] }}");
                        mask-repeat: no-repeat;
                        mask-size: cover;
                        mask-position: center;
                    }
                </style>
            </div>
            <div class="absolute top-[40px] left-0 right-0 flex flex-col items-center justify-center space-y-2 px-12">
                {{-- <img src="" class="object-contain h-[40px]!" /> --}}

                <div class="relative">
                    {{-- <img src="{{ $details['call_to_action_img'] }}" class="w-full h-full object-cover safari-clip" /> --}}
                    <div class="h-[60px] w-[130px] brand-identity-logo"></div>
                    <div class="absolute inset-0 opacity-75 brand-identity-logo"
                        style="background-color:{{ $details['call_to_action_fg_color'] }}"></div>
                </div>
                <style>
                    .brand-identity-logo {
                        -webkit-mask-image: url("/images/brand-identity-black.png");
                        -webkit-mask-repeat: no-repeat;
                        -webkit-mask-size: contain;
                        -webkit-mask-position: center;

                        mask-repeat: no-repeat;
                        mask-size: contain;
                        mask-position: center;
                    }
                </style>

                <h2 class="font-bold text-center text-2xl" style="color: {{ $details['call_to_action_fg_color'] }}">
                    {{ $details['call_to_action_title'] }}</h2>
                <h3 class="text-center text-xl" style="color: {{ $details['call_to_action_fg_color'] }}">
                    {{ $details['call_to_action_description'] }}
                </h3>
            </div>

            <div class="absolute flex items-center justify-center left-0 right-0 -bottom-[80px] lg:-bottom-[50px]!">
                <div class="relative h-[200px]! w-100">
                    <img src="{{ $details['call_to_action_img_1'] }}"
                        class="absolute h-[200px]! w-[200px]! -left-[20px] object-cover border-5! border-white! rounded-md shadow-md -rotate-8" />
                    <div class="absolute inset-0 flex justify-center z-1">
                        <img src="{{ $details['call_to_action_img_2'] }}"
                            class="mt-[20px] h-[200px]! w-[200px]! object-cover border-5! border-white! rounded-md shadow-md" />
                    </div>
                    <img src="{{ $details['call_to_action_img_3'] }}"
                        class="absolute h-[200px]! w-[200px]! -right-[20px] object-cover border-5! border-white! rounded-md shadow-md rotate-8" />
                </div>
            </div>
        </div>
        <div>
            <div class="mt-[140px] flex gap-12 justify-center flex-col lg:flex-row items-center">
                <div class="flex gap-2">
                    <svg width="40" height="40" viewBox="0 0 48 49" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M24 42.8596C33.9411 42.8596 42 34.8007 42 24.8596C42 14.9185 33.9411 6.85962 24 6.85962C14.0589 6.85962 6 14.9185 6 24.8596C6 34.8007 14.0589 42.8596 24 42.8596Z"
                            stroke="black" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M22 16.8596V26.8596H32" stroke="black" stroke-width="4" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <div>
                        <h2 class="text-xl">{{ $details['open_time_title'] }}</h2>
                        <p class="text-lg light-text">
                            {{ $details['open_time_value'] }}
                        </p>
                    </div>
                </div>
                @if ($details['show_all_ages'] ?? false)
                    <div class="flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="40" height="40"
                            color="#000000" fill="none">
                            <path
                                d="M15.5 11C15.5 9.067 13.933 7.5 12 7.5C10.067 7.5 8.5 9.067 8.5 11C8.5 12.933 10.067 14.5 12 14.5C13.933 14.5 15.5 12.933 15.5 11Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M15.4827 11.3499C15.8047 11.4475 16.1462 11.5 16.5 11.5C18.433 11.5 20 9.933 20 8C20 6.067 18.433 4.5 16.5 4.5C14.6851 4.5 13.1928 5.8814 13.0173 7.65013"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M10.9827 7.65013C10.8072 5.8814 9.31492 4.5 7.5 4.5C5.567 4.5 4 6.067 4 8C4 9.933 5.567 11.5 7.5 11.5C7.85381 11.5 8.19535 11.4475 8.51727 11.3499"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path d="M22 16.5C22 13.7386 19.5376 11.5 16.5 11.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M17.5 19.5C17.5 16.7386 15.0376 14.5 12 14.5C8.96243 14.5 6.5 16.7386 6.5 19.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path d="M7.5 11.5C4.46243 11.5 2 13.7386 2 16.5" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <div>
                            <h2 class="text-xl">{{ $details['all_ages'] ?? 'All Ages Welcome' }}</h2>
                            <p class="text-lg light-text">
                                {{ $details['all_ages_value'] ?? 'Family-friendly tours' }}
                            </p>
                        </div>
                    </div>
                @endif
                @if ($details['show_equipment_rental'] ?? false)
                    <div class="flex gap-2">
                        <svg width="48" height="49" viewBox="0 0 48 49" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M23.9998 42.8596L32.9998 20.8596M35.2398 7.70558L32.2678 18.8596C32.1877 19.1578 32.2191 19.475 32.3559 19.7517C32.4928 20.0285 32.7258 20.246 33.0114 20.3634C33.297 20.4808 33.6156 20.4901 33.9075 20.3897C34.1995 20.2892 34.4449 20.0858 34.5978 19.8176L40.3258 9.79358C40.5209 9.45156 40.6409 9.07187 40.6777 8.67983C40.7145 8.28778 40.6673 7.89239 40.5392 7.52003C40.4112 7.14766 40.2052 6.80688 39.935 6.52041C39.6649 6.23394 39.3367 6.00835 38.9725 5.85871C38.6083 5.70906 38.2163 5.63879 37.8228 5.65258C37.4293 5.66637 37.0432 5.7639 36.6904 5.93867C36.3375 6.11345 36.026 6.36144 35.7765 6.66612C35.5271 6.9708 35.3454 7.32517 35.2438 7.70558M14.9418 35.3856L23.9998 42.8076C23.2398 43.5876 22.5098 44.3876 21.4358 44.7016C20.8958 44.8596 20.3198 44.8596 19.1638 44.8596H13.2918C10.2478 44.8596 7.39176 43.8876 6.31776 40.7296C5.30776 37.7616 6.70376 32.8376 10.4778 32.8596C11.8698 32.8676 12.8938 33.7076 14.9418 35.3856Z"
                                stroke="black" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div>
                            <h2 class="text-xl">Equipment rental available</h2>
                            <p class="text-lg light-text">
                                High Quality Equipment
                            </p>
                        </div>
                    </div>
                @endif
                @if (!empty($details['ticket_title']))
                    <div class="flex gap-2">
                        <svg width="40" height="40" viewBox="0 0 48 49" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6 20.8596H4C4 21.3901 4.21071 21.8988 4.58579 22.2738C4.96086 22.6489 5.46957 22.8596 6 22.8596V20.8596ZM6 28.8596V26.8596C5.46957 26.8596 4.96086 27.0703 4.58579 27.4454C4.21071 27.8205 4 28.3292 4 28.8596H6ZM42 20.8596V22.8596C42.5304 22.8596 43.0391 22.6489 43.4142 22.2738C43.7893 21.8988 44 21.3901 44 20.8596H42ZM42 28.8596H44C44 28.3292 43.7893 27.8205 43.4142 27.4454C43.0391 27.0703 42.5304 26.8596 42 26.8596V28.8596ZM10 12.8596H20V8.85962H10V12.8596ZM20 12.8596H38V8.85962H20V12.8596ZM38 36.8596H20V40.8596H38V36.8596ZM20 36.8596H10V40.8596H20V36.8596ZM18 10.8596V38.8596H22V10.8596H18ZM7.414 23.4456C7.78894 23.8207 7.99957 24.3293 7.99957 24.8596C7.99957 25.3899 7.78894 25.8986 7.414 26.2736L10.242 29.1016C11.3668 27.9765 11.9987 26.4506 11.9987 24.8596C11.9987 23.2686 11.3668 21.7428 10.242 20.6176L7.414 23.4456ZM40.586 26.2736C40.2111 25.8986 40.0004 25.3899 40.0004 24.8596C40.0004 24.3293 40.2111 23.8207 40.586 23.4456L37.758 20.6176C36.6332 21.7428 36.0013 23.2686 36.0013 24.8596C36.0013 26.4506 36.6332 27.9765 37.758 29.1016L40.586 26.2736ZM6 22.8596C6.514 22.8596 7.024 23.0536 7.414 23.4456L10.242 20.6176C9.11704 19.4923 7.59117 18.86 6 18.8596V22.8596ZM8 20.8596V14.8596H4V20.8596H8ZM8 34.8596V28.8596H4V34.8596H8ZM7.414 26.2736C7.03901 26.6487 6.53039 26.8595 6 26.8596V30.8596C7.532 30.8596 9.072 30.2736 10.242 29.1016L7.414 26.2736ZM40.586 23.4456C40.961 23.0705 41.4696 22.8597 42 22.8596V18.8596C40.468 18.8596 38.928 19.4456 37.758 20.6176L40.586 23.4456ZM40 14.8596V20.8596H44V14.8596H40ZM40 28.8596V34.8596H44V28.8596H40ZM42 26.8596C41.4696 26.8595 40.961 26.6487 40.586 26.2736L37.758 29.1016C38.883 30.2269 40.4088 30.8593 42 30.8596V26.8596ZM10 36.8596C9.46957 36.8596 8.96086 36.6489 8.58579 36.2738C8.21071 35.8988 8 35.3901 8 34.8596H4C4 36.4509 4.63214 37.977 5.75736 39.1023C6.88258 40.2275 8.4087 40.8596 10 40.8596V36.8596ZM38 40.8596C39.5913 40.8596 41.1174 40.2275 42.2426 39.1023C43.3679 37.977 44 36.4509 44 34.8596H40C40 35.3901 39.7893 35.8988 39.4142 36.2738C39.0391 36.6489 38.5304 36.8596 38 36.8596V40.8596ZM38 12.8596C38.5304 12.8596 39.0391 13.0703 39.4142 13.4454C39.7893 13.8205 40 14.3292 40 14.8596H44C44 13.2683 43.3679 11.7422 42.2426 10.617C41.1174 9.49176 39.5913 8.85962 38 8.85962V12.8596ZM10 8.85962C8.4087 8.85962 6.88258 9.49176 5.75736 10.617C4.63214 11.7422 4 13.2683 4 14.8596H8C8 14.3292 8.21071 13.8205 8.58579 13.4454C8.96086 13.0703 9.46957 12.8596 10 12.8596V8.85962Z"
                                fill="black" />
                        </svg>
                        <div>
                            <h2 class="text-xl">{{ $details['ticket_title'] }}</h2>
                            <p class="text-lg light-text">
                                {{ $details['ticket_value'] }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="mt-[50px] mb-[50px] flex flex-col items-center gap-4 px-12">
            <x-form.button label="Book Now" buttonClass="text-lg!" />
            <p class="opacity-50 text-center">Secure online booking • Instant confirmation • Flexible cancellation</p>
        </div>
    </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.7/viewer.js"
    integrity="sha512-yCoaAsH23sTJL1ds2vCO4YuFWLfmyh+n8f2IGGL+fWAtMj+EzNvy2utWykHwbhs07I4a7auuXlCOJBIE601vuQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    new Viewer(document.getElementById('images'));
    new Viewer(document.getElementById('peek-images'));
</script>
