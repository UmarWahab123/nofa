@php
    $text_main_color = $textMainColor ?? '#ffffff';
    $text_sub_color = $textSubColor ?? '#000000';
    $scrolled_bg_color = '#ffffff';
    $header_main_logo = $headerMainLogo ?? '/images/logo-white-fit.png';
    $header_sub_logo = $headerSubLogo ?? '/images/logo-black-fit.png';
    $header_bg_color = $headerBGColor ?? 'bg-transparent';
@endphp

<header id="mainHeader" x-data="{ menu: '' }"
    class="fixed top-0 left-0 w-full z-50 px-4 lg:px-12 py-3 flex justify-between items-center {{ $header_bg_color }} transition-colors duration-300"
    style="color: {{ $text_main_color }};">
    <a href="{{ route('homePage') }}">
        <img id="logo" src="{{ $header_main_logo }}" alt="nofa-logo" width="80px"
            class="transition-colors duration-300" />
    </a>
    <div class="hidden lg:block md:block">
        <ul class="flex gap-8 list-none p-0 m-0 text-sm">
            <li><a href="{{ route('featuredArea', ['slug' => 'guest-lodge']) }}">Accommodation</a></li>
            <li @mouseenter="if (menu !== 'tours_menu') menu = 'tours_menu'" @mouseleave="menu = null"
                class="cursor-pointer">
                <span class="flex items-center gap-1">
                    Activities and Tours
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" height="14" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </span>
                <x-dropdown dropdownId="tours_menu" class="mt-4 text-black w-[250px]! shadow-xl! p-0! py-2!">
                    <ul class="space-y-1 text-sm">
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            <a href="{{ route('featuredArea', ['slug' => 'safari-tours']) }}">Wildlife Safari</a>
                        </li>
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            <a href="{{ route('featuredArea', ['slug' => 'horse-riding']) }}">Equestrian Resort</a>
                        </li>
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            <a href="{{ route('featuredArea', ['slug' => 'private-corporate-events']) }}">Corporate and
                                Private Events</a>
                        </li>
                    </ul>
                </x-dropdown>
            </li>
            <li @mouseenter="if (menu !== 'recreation_menu') menu = 'recreation_menu'" @mouseleave="menu = null"
                class="cursor-pointer">
                <span class="flex items-center gap-1">
                    Recreation
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" height="14" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </span>
                <x-dropdown dropdownId="recreation_menu" class="mt-4 text-black w-[250px]! shadow-xl! p-0! py-2!">
                    <ul class="space-y-1 text-sm">
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            <a href="{{ route('featuredArea', ['slug' => 'adventure-park']) }}">Adventure Park</a>
                        </li>
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            <a href="{{ route('featuredArea', ['slug' => 'golf-course']) }}">Golf Course</a>
                        </li>
                    </ul>
                </x-dropdown>
            </li>
            <li>
                <a id="lang-switcher" href="#" class="flex items-center gap-2">
                    {{ app()->getLocale() == 'en' ? 'عربي' : 'English' }}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="14"
                        width="14">
                        <path fill-rule="evenodd"
                            d="M9 2.25a.75.75 0 0 1 .75.75v1.506a49.384 49.384 0 0 1 5.343.371.75.75 0 1 1-.186 1.489c-.66-.083-1.323-.151-1.99-.206a18.67 18.67 0 0 1-2.97 6.323c.318.384.65.753 1 1.107a.75.75 0 0 1-1.07 1.052A18.902 18.902 0 0 1 9 13.687a18.823 18.823 0 0 1-5.656 4.482.75.75 0 0 1-.688-1.333 17.323 17.323 0 0 0 5.396-4.353A18.72 18.72 0 0 1 5.89 8.598a.75.75 0 0 1 1.388-.568A17.21 17.21 0 0 0 9 11.224a17.168 17.168 0 0 0 2.391-5.165 48.04 48.04 0 0 0-8.298.307.75.75 0 0 1-.186-1.489 49.159 49.159 0 0 1 5.343-.371V3A.75.75 0 0 1 9 2.25ZM15.75 9a.75.75 0 0 1 .68.433l5.25 11.25a.75.75 0 1 1-1.36.634l-1.198-2.567h-6.744l-1.198 2.567a.75.75 0 0 1-1.36-.634l5.25-11.25A.75.75 0 0 1 15.75 9Zm-2.672 8.25h5.344l-2.672-5.726-2.672 5.726Z"
                            clip-rule="evenodd" />
                    </svg>

                </a>

                <script>
                    const currentLocale = "{{ app()->getLocale() }}";
                    let newLocale = currentLocale === "en" ? "ar" : "en";
                    const pathParts = window.location.pathname.split("/").filter(Boolean);
                    if (pathParts.length && (pathParts[0] === "en" || pathParts[0] === "ar")) {
                        pathParts.shift();
                    }
                    const newPath = "/" + [newLocale, ...pathParts].join("/");
                    const query = window.location.search;
                    const hash = window.location.hash;
                    const newUrl = window.location.origin + newPath + query + hash;
                    document.getElementById('lang-switcher').href = newUrl;
                </script>
            </li>
        </ul>
    </div>
    {{-- <x-locale-selector /> --}}

    <div class="hidden lg:block md:block">
        @if (!Auth::check())
            <a href="{{ route('signUp') }}">
                <x-form.button id="auth-btn" label="Register/Login" variant="outlined"
                    buttonClass="text-xs hover:bg-gray-400/25! border-opacity-25!"
                    style="color: {{ $text_main_color }} !important; border: 1px solid {{ $text_main_color }}4D !important;" />
            </a>
        @else
            <div class="relative">
                <div @click="menu = 'user_menu'">
                    <img src="/images/avatar.png" class="rounded-full h-[40px] w-[40px] cursor-pointer" />
                </div>
                <x-dropdown dropdownId="user_menu"
                    class="mt-2 ltr:right-0 rtl:left-0 text-black w-[250px]! shadow-xl! p-0! py-2!">
                    <ul class="space-y-1 text-sm">
                        <div class="px-3 text-lg">
                            <h3 class="font-bold text-sm">{{ Auth::user()->name }}</h3>
                            <p class="text-sm">{{ Auth::user()->email }}</p>
                        </div>
                        <x-divider class="mt-4! mb-2" />
                        @php
                            $menu = [
                                [
                                    'label' => 'Admin',
                                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  width="18" height="18" color="#000000" fill="none">
                                                    <path d="M18.7088 3.49534C16.8165 2.55382 14.5009 2 12 2C9.4991 2 7.1835 2.55382 5.29116 3.49534C4.36318 3.95706 3.89919 4.18792 3.4496 4.91378C3 5.63965 3 6.34248 3 7.74814V11.2371C3 16.9205 7.54236 20.0804 10.173 21.4338C10.9067 21.8113 11.2735 22 12 22C12.7265 22 13.0933 21.8113 13.8269 21.4338C16.4576 20.0804 21 16.9205 21 11.2371L21 7.74814C21 6.34249 21 5.63966 20.5504 4.91378C20.1008 4.18791 19.6368 3.95706 18.7088 3.49534Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M12 2V22M21 11H3" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>',
                                    'url' => route('adminBookings'),
                                ],
                                [
                                    'label' => 'Bookings',
                                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                                color="#000000" fill="none">
                                                <path d="M16 2V6M8 2V6" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M21 13V12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M3 10H21" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M17.5 18.5C16.3954 18.5 15.5 17.6046 15.5 16.5C15.5 15.3954 16.3954 14.5 17.5 14.5C18.6046 14.5 19.5 15.3954 19.5 16.5C19.5 17.6046 18.6046 18.5 17.5 18.5ZM17.5 18.5C19.433 18.5 21 20.067 21 22M17.5 18.5C15.567 18.5 14 20.067 14 22"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>',
                                    'url' => route('userDashboard', ['tab' => 'bookings']),
                                ],
                                [
                                    'label' => 'Cancellation and Refund',
                                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                                    color="#000000" fill="none">
                                                    <circle cx="12" cy="12" r="10" stroke="#141B34" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M12 8V12.5" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M12 15.9883V15.9983" stroke="#141B34" stroke-width="1.8" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>',
                                ],
                                [
                                    'label' => 'Promos',
                                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                                color="#000000" fill="none">
                                                <path
                                                    d="M4 11V15C4 18.2998 4 19.9497 5.02513 20.9749C6.05025 22 7.70017 22 11 22H13C16.2998 22 17.9497 22 18.9749 20.9749C20 19.9497 20 18.2998 20 15V11"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M3 9C3 8.25231 3 7.87846 3.20096 7.6C3.33261 7.41758 3.52197 7.26609 3.75 7.16077C4.09808 7 4.56538 7 5.5 7H18.5C19.4346 7 19.9019 7 20.25 7.16077C20.478 7.26609 20.6674 7.41758 20.799 7.6C21 7.87846 21 8.25231 21 9C21 9.74769 21 10.1215 20.799 10.4C20.6674 10.5824 20.478 10.7339 20.25 10.8392C19.9019 11 19.4346 11 18.5 11H5.5C4.56538 11 4.09808 11 3.75 10.8392C3.52197 10.7339 3.33261 10.5824 3.20096 10.4C3 10.1215 3 9.74769 3 9Z"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                                <path
                                                    d="M6 3.78571C6 2.79949 6.79949 2 7.78571 2H8.14286C10.2731 2 12 3.7269 12 5.85714V7H9.21429C7.43908 7 6 5.56091 6 3.78571Z"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                                <path
                                                    d="M18 3.78571C18 2.79949 17.2005 2 16.2143 2H15.8571C13.7269 2 12 3.7269 12 5.85714V7H14.7857C16.5609 7 18 5.56091 18 3.78571Z"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                                <path d="M12 11L12 22" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>',
                                    'url' => route('userDashboard', ['tab' => 'promos']),
                                ],
                                [
                                    'label' => 'Sign Out',
                                    'url' => '/signout',
                                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                                color="#000000" fill="none">
                                                <path
                                                    d="M15 17.499C15 18.429 15 18.894 14.8978 19.2755C14.6204 20.3108 13.8117 21.1194 12.7765 21.3968C12.395 21.499 11.93 21.499 11 21.499H9C6.17157 21.499 4.75736 21.499 3.87868 20.6204C3 19.7417 3 18.3275 3 15.499V8.50113C3 5.67292 3 4.25882 3.87859 3.38015C4.75718 2.50149 6.17129 2.50137 8.9995 2.50113L11.0016 2.50097C11.9298 2.50089 12.394 2.50085 12.7748 2.60266C13.8113 2.87976 14.621 3.68933 14.8982 4.72584C15 5.10667 15 5.5708 15 6.49904"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M15 19.501C17.8284 19.501 19.2426 19.501 20.1213 18.6223C21 17.7436 21 16.3294 21 13.501V10.501C21 7.67253 21 6.25832 20.1213 5.37964C19.2426 4.50096 17.8284 4.50096 15 4.50096"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M16 12.001H9M14.5001 9.50096C14.5001 9.50096 17 11.3422 17 12.001C17 12.6598 14.5 14.501 14.5 14.501"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>',
                                ],
                            ];
                        @endphp
                        @foreach ($menu as $item)
                            <li>
                                <a href="{{ $item['url'] ?? '#' }}"
                                    class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                                    {!! $item['icon'] !!}
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </x-dropdown>
            </div>
        @endif
    </div>
    <div class="block lg:hidden md:hidden">
        <div class="p-2 mt-1 rounded-md hover:bg-gray-500/50 cursor-pointer" @click="menu = 'header_menu'">
            <svg id="hamburger-menu-btn" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                height="24" color="{{ $text_main_color }}" fill="none">
                <path d="M20 12L10 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round">
                </path>
                <path d="M20 5L4 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round">
                </path>
                <path d="M20 19L4 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round">
                </path>
            </svg>
        </div>
        <x-dropdown dropdownId="header_menu"
            class="inset-0 w-full h-full! rounded-none! border-none! bg-transparent! shadow-none! p-0! m-0!">
            <div class="h-[100vh] w-full bg-white p-4 flex flex-col gap-24 items-center justify-center text-black!">
                <img id="logo" src="/images/logo-black-fit.png" alt="nofa-logo" width="180px" />
                <ul class="space-y-6 list-none text-lg text-center">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Accommodations</a></li>
                    <li><a href="#">Activities and Tours</a></li>
                    <li><a href="#">Recreation</a></li>
                </ul>
                <div class="rounded-full border p-4 cursor-pointer hover:bg-gray-300" @click="menu = ''">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                        color="#000000" fill="none">
                        <path d="M18 6L6.00081 17.9992M17.9992 18L6 6.00085" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
        </x-dropdown>
    </div>
</header>

<script>
    const header = document.getElementById('mainHeader')
    const logo = document.getElementById('logo')
    const hamburgerMenuBtn = document.getElementById('hamburger-menu-btn')
    const authBtn = document.getElementById('auth-btn')

    window.addEventListener('scroll', () => {
        if (window.scrollY > 120) {
            header.classList.remove('bg-transparent', 'shadow-none')
            header.classList.add('shadow-lg')
            header.style.backgroundColor = "{{ $scrolled_bg_color }}";
            header.style.color = "{{ $text_sub_color }}";
            logo.src = '{{ $header_sub_logo }}';

            if (hamburgerMenuBtn) {
                hamburgerMenuBtn.style.color = "{{ $text_sub_color }}";
            }

            if (authBtn) {
                authBtn.setAttribute('style', `
                color: {{ $text_sub_color }} !important;
                border: 1px solid {{ $text_sub_color }}4D !important;;
                `);
            }


        } else {
            header.classList.remove('shadow-lg')
            header.classList.add('shadow-none')
            header.style.backgroundColor = "transparent";
            header.style.color = "{{ $text_main_color }}";
            logo.src = '{{ $header_main_logo }}';
            hamburgerMenuBtn.style.color = "{{ $text_main_color }}";

            if (authBtn) {
                authBtn.style.color = "{{ $text_main_color }}";
                authBtn.setAttribute('style', `
                color: {{ $text_main_color }} !important;
                border: 1px solid {{ $text_main_color }}4D !important;;
                `);
            }

        }
    })
</script>
