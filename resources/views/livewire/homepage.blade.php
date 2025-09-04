<main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/Draggable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <section alt="hero" class="hero relative h-[100vh] overflow-hidden">
        <div class="absolute inset-0 h-[75vh] bg-linear-to-b from-[#0162a1] to-transparent"></div>
        <img src="/images/homepage/hero.png" class="h-[100vh]! w-[100vw]! object-cover lg:object-[0%_-10px]">
        <div class="absolute inset-0 flex mt-[20vh] justify-center">
            <h1 class="max-w-[600px] text-center text-3xl text-white drop-shadow-xl">
                Discover the Kingdom’s Hidden Safari, Where the Wild Meets Wonder. An Adventure into Saudi’s Untamed
                Escape where Nature & Luxury Meets.
            </h1>
        </div>
    </section>

    <section>
        <div class="grid grid-cols-12">
            <div class="col-span-12 lg:col-span-6">
                <img src="/images/homepage/about.png" class="object-cover h-[500px]! w-[100%]">
            </div>
            <div class="col-span-12 lg:col-span-6 flex flex-col gap-6 rounded-xl justify-center items-center p-12">
                <div class="bg-secondary h-[2px] w-[60px]"></div>
                <h2 class="subheading uppercase">About Nofa</h2>
                <h3 class="subheading text-xl text-center">Welcome to Nofa Resorts – A Unique Wildlife & Leisure
                    Destination in
                    Riyadh</h3>
                <p class="text-center">Nestled just outside the bustling city, Nofa is home to Saudi Arabia’s first true
                    African-style safari park. With over 85 species and more than 2800 animals, an elegant Guest Lodge,
                    thrilling Adventure Park, a scenic Golf Course, and immersive cultural and nature experiences, Nofa
                    Resorts offers a one-of-a-kind getaway where wild meets luxury.</p>
                <x-form.button label="LEARN MORE" />
            </div>
        </div>
    </section>

    <section class="p-12 bg-special-background space-y-6">
        <div class="bg-secondary h-[2px] w-[60px]"></div>
        <div>
            <h2 class="text-xl subheading uppercase text-white">FEATURED DESTINATIONS</h2>
            <p class="text-white">NOFA Offers various accommodations, activities, tours, and
                recreation </p>
        </div>
        @php
            $areas = config('app.areas');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($areas as $area)
                <a href="{{ route('featuredArea', ['slug' => $area['slug']]) }}">
                    <div class="relative aspect-square rounded-md overflow-hidden bg-cover bg-center flex items-end text-white"
                        style="background-image: url('{{ $area['cover'] }}')">
                        <div class="w-full px-4 pb-4 pt-9 bg-linear-to-t from-black to-transparent">
                            <h4 class="text-sm tracking-wide">{{ $area['subtitle'] }}</h4>
                            <h3 class="text-xl">{{ $area['title'] }}</h3>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="p-12 space-y-6">
        <div class="bg-secondary h-[2px] w-[60px]"></div>
        <div class="flex space-between">
            <div class="flex-1">
                <h2 class="text-xl subheading uppercase">FEATURED DESTINATIONS</h2>
                <p class="">NOFA Offers various accommodations, activities, tours, and
                    recreation </p>
            </div>
            <div class="flex gap-4">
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
        </div>

        @php
            $offers = [
                [
                    'subtitle' => 'Enjoy luxury with your family and friends',
                    'title' => 'Save SAR100 on Guest Lodge bookings',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
                [
                    'subtitle' => 'Enjoy luxury tour with your family and friends',
                    'title' => 'Get 15% off Safari Tours this weekend!',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
                [
                    'subtitle' => 'Enjoy luxury with your family and friends',
                    'title' => 'Book for 4, Pay for 3 – Family Adventure Special',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
                [
                    'subtitle' => 'Enjoy luxury with your family and friends',
                    'title' => 'Book for 4, Pay for 3 – Family Adventure Special',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
                [
                    'subtitle' => 'Enjoy luxury with your family and friends',
                    'title' => 'Book for 4, Pay for 3 – Family Adventure Special',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
                [
                    'subtitle' => 'Enjoy luxury with your family and friends',
                    'title' => 'Book for 4, Pay for 3 – Family Adventure Special',
                    'cover' => '/images/homepage/luxury-villa.png',
                    'price_label' => '$15 USD/Night',
                ],
            ];
        @endphp

        <div id="offers-container"
            class="flex gap-6 w-full overflow-x-auto overflow-y-hidden flex-nowrap scroll-smooth no-scrollbar snap-x snap-mandatory">
            @foreach ($offers as $offer)
                <div class="space-y-4 w-[300px] shrink-0 snap-start">
                    <div class="relative rounded-md overflow-hidden">
                        <div class="absolute">
                            <div class="relative">
                                <div class="absolute p-2 mt-1">
                                    <p class="text-xs">Starting at</p>
                                    <p class="">{{ $offer['price_label'] }}</p>
                                </div>
                                <img src="/images/brand/curved-yellow.svg" class="h-[150px] w-[150px] object-contain" />
                            </div>
                        </div>
                        <img src="{{ $offer['cover'] }}" class="h-[300px]! w-[300px] object-cover" />
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-xl">
                            {{ $offer['title'] }}
                        </h2>
                        <p class="opacity-50">{{ $offer['subtitle'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex flex-col items-center">
            <x-form.button label="VIEW ALL OFFERS AND PACKAGES" variant="outlined" buttonClass="mt-4 text-xs" />
        </div>

        <script>
            const container = document.getElementById("offers-container");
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
    </section>

    <section>
        <div class="grid grid-cols-12">
            <div class="col-span-12 lg:col-span-6 flex flex-col gap-6 rounded-xl justify-center items-start p-12">
                <div class="bg-secondary h-[2px] w-[60px]"></div>
                <h2 class="subheading uppercase">What's New</h2>
                <h3 class="subheading text-xl">
                    Now Open: The New Adventure Park!
                </h3>
                <p class=""> Over 250 thrilling activities, including a mega zip line, free fall tower, and wall
                    climbing arena are now open to all Nofa guests! Whether you're a thrill-seeker or family adventurer,
                    the new zone guarantees fun at every level.</p>
                <x-form.button label="LEARN MORE" />
            </div>
            <div class="col-span-12 lg:col-span-6">
                <img src="/images/homepage/about.png" class="object-cover h-[500px]! w-[100%]">
            </div>
        </div>
    </section>

    <section class="mt-8 p-12 flex flex-col items-center space-y-6">
        <div class="flex flex-col items-center space-y-4">
            <div class="bg-secondary h-[2px] w-[60px]"></div>
            <h2 class="text-xl subheading uppercase">Contact Us</h2>
        </div>

        @php
            $contacts = [
                [
                    'title' => 'Safari Tours',
                    'email' => 'safaris@nofaresorts.com',
                    'phone' => '+966-59-325 5918',
                    'whatsapp' => 'Whats App:  +966-59-325 5918',
                    'location' => 'New Mecca Highway, Tebrak, Riyadh, Saudi Arabia',
                ],
                [
                    'title' => 'Guest Lodge',
                    'email' => 'reservations@nofaresorts.com',
                    'phone' => '+966-59-325 5918',
                    'whatsapp' => 'Whats App:  +966-59-325 5918',
                    'location' => 'New Mecca Highway, Tebrak, Riyadh, Saudi Arabia',
                ],
                [
                    'title' => 'Golf Tee Time',
                    'email' => 'golf@nofaresorts.com',
                    'phone' => '+966-59-325 3721',
                    'opening_hours' => 'Opening Hours: Daily from 8:00 AM to 4:00 PM',
                    'location' => 'New Mecca Highway, Tebrak, Riyadh, Saudi Arabia',
                ],
            ];

            $icons = [
                'email' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>',
                'phone' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>',
                'whatsapp' =>
                    '<svg role="img" class="size-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WhatsApp</title><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
                'location' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>',
                'opening_hours' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>',
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($contacts as $contact)
                <div class="space-y-4">
                    <h2 class="text-center text-xl subheading">{{ $contact['title'] }}</h2>
                    @foreach ($contact as $key => $item)
                        @if ($key != 'title')
                            <div class="flex gap-2 items-start justify-center">
                                <div>
                                    {!! $icons[$key] !!}
                                </div>
                                <p class="flex-1">{{ $item }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <div id="googleMap" style="height:75vh;" class="m-12"></div>
        <script>
            function myMap() {
                var myCoordinates = new google.maps.LatLng(24.376591636833155, 45.921871972965064);

                var mapProp = {
                    center: myCoordinates,
                    zoom: 15,
                };

                var map = new google.maps.Map(document.getElementById("googleMap"), mapProp);

                // Add a marker
                var marker = new google.maps.Marker({
                    position: myCoordinates,
                    map: map,
                    title: "Here is the location!" // optional
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAM77_wkIiDgxmykERlsi2OYz3lGdfs5SE&callback=myMap">
        </script>
    </section>

    <section>
        <div class="grid grid-cols-12">
            <div class="col-span-12 lg:col-span-6 flex flex-col gap-6 rounded-xl justify-center items-start p-12">
                <div class="bg-secondary h-[2px] w-[60px]"></div>
                <h2 class="subheading uppercase">
                    How to get there
                </h2>
                <div></div>
                <h3 class="subheading text-xl">
                    From Riyadh City Center:
                </h3>

                <ul class="list-disc space-y-4">
                    <li>Head west via Makkah Road (Route 40)</li>
                    <li>Drive straight for ~85km</li>
                    <li>Take the Tebrak Exit, follow signs to Nofa Resorts</li>
                    <li>Travel time: 50–60 minutes by car</li>
                </ul>

                <p>
                    Coming by Uber or private driver? Just enter "Nofa Resort, Tebrak" in your GPS or app.
                </p>

                <div class="flex border border-[#8C6602] p-2 rounded-md items-center gap-2 shadow-sm">
                    <svg width="18" height="18" viewBox="0 0 22 22" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M3 9C3 5.229 3 3.343 4.172 2.172C5.344 1.001 7.229 1 11 1C14.771 1 16.657 1 17.828 2.172C18.999 3.344 19 5.229 19 9V11C19 14.771 19 16.657 17.828 17.828C16.656 18.999 14.771 19 11 19C7.229 19 5.343 19 4.172 17.828C3.001 16.656 3 14.771 3 11V9Z"
                            stroke="#8C6602" stroke-width="1.5" />
                        <path
                            d="M14.5 15H16M6 15H7.5M5 18.5V20C5 20.2652 5.10536 20.5196 5.29289 20.7071C5.48043 20.8946 5.73478 21 6 21H7.5C7.76522 21 8.01957 20.8946 8.20711 20.7071C8.39464 20.5196 8.5 20.2652 8.5 20V19M17 18.5V20C17 20.2652 16.8946 20.5196 16.7071 20.7071C16.5196 20.8946 16.2652 21 16 21H14.5C14.2348 21 13.9804 20.8946 13.7929 20.7071C13.6054 20.5196 13.5 20.2652 13.5 20V19M19 8H20C20.2652 8 20.5196 8.10536 20.7071 8.29289C20.8946 8.48043 21 8.73478 21 9V10C21 10.1552 20.9639 10.3084 20.8944 10.4472C20.825 10.5861 20.7242 10.7069 20.6 10.8L19 12H3L1.4 10.8C1.2758 10.7069 1.175 10.5861 1.10557 10.4472C1.03614 10.3084 1 10.1552 1 10V9C1 8.73478 1.10536 8.48043 1.29289 8.29289C1.48043 8.10536 1.73478 8 2 8H3"
                            stroke="#8C6602" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M18.5 4H3.5" stroke="#8C6602" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <p class="text-[#8C6602]">Shuttle Available</p>
                </div>
            </div>
            <div class="relative col-span-12 lg:col-span-6 h-[600px]">
                <img src="/images/homepage/curved-background.png"
                    class="absolute z-0 bottom-0 right-0 object-contain" />
                <img src="/images/homepage/jeep.png"
                    class="absolute z-10 bottom-0 h-[600px] w-[600px] left-0 object-cover" />
            </div>
        </div>
    </section>

    <section alt="hero" class="hero relative h-[60vh] overflow-hidden">
        <div class="absolute inset-0 h-[60vh] bg-[rgba(0,0,0,0.5)]"></div>
        <img src="/images/homepage/sub-footer.png" class="h-[60vh]! w-[100%]! object-cover lg:object-[0%_-300px]">
        <div class="absolute inset-0 flex justify-start items-center px-12">
            <div>
                <h2 class="max-w-[600px] text-3xl text-white drop-shadow-xl">
                    Subscribe to our newsletter
                </h2>
                <p class="text-white text-lg">Subscribe for exclusive insights, updates, and more!</p>
                <div class="mt-8 flex gap-4 flex-col lg:flex-row items-start">
                    <x-form.text-field containerClass="bg-white flex-1 py-2" placeholder="Your Email"
                        wire:model="newsletter_email" errorClass="text-white!" />
                    <x-form.button label="Subscribe Now" buttonClass="py-3!" wire:click='subscribe_newsletter' />
                </div>
            </div>
        </div>
    </section>
</main>
