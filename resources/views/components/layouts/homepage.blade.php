<!doctype html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir={{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}>

<head>
    <title>{{ $page_title ?? (session('page_title') ?? trans('meta.title')) }}</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    @vite('resources/css/app.css')

    <link rel="shortcut     icon" href="/images/favicon.ico" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.7/viewer.css"
        integrity="sha512-9NawOLzuLE2GD22PJ6IPWXEjPalb/FpdH1qMpgXdaDM+0OfxEV75ZCle6KhZi0vM6ZWvMrNnIZv6YnsL+keVmA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" />
    <meta name="google-signin-client_id" content="{{ env('GOOGLE_OAUTH_CLIENT_ID') }}">

    <style>
        body {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-weight: 400;
            font-style: normal;
        }

        h1,
        h2 {
            font-weight: 600;
        }

        strong,
        .bold {
            font-weight: 700;
        }

        strong,
        .extra-bold {
            font-weight: 900;
        }

        .light-text {
            font-weight: 400;
        }

        .subheading {
            font-weight: 500;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://apis.google.com/js/platform.js" async defer></script>

    @livewireStyles
</head>

<body>
    <div class="fixed top-0 left-0 w-full z-50">
        <x-homepage.header textMainColor="{{ $header_text_main_color ?? '#FFFFFF' }}"
            textSubColor="{{ $header_text_sub_color ?? '#000000' }}"
            headerMainLogo="{{ $header_main_logo ?? '/images/logo-white-fit.png' }}"
            headerSubLogo="{{ $header_sub_logo ?? '/images/logo-black-fit.png' }}"
            headerBGColor="{{ $header_bg_color ?? 'bg-transparent' }}" />
    </div>
    <div>
        {{ $slot }}
    </div>
    <x-homepage.footer />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" />
    <script>
        localStorage.setItem('locale', "{{ app()->getLocale() }}")
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    @stack('scripts')
    @livewireScripts

    <script>
        function showToast(values) {
            let {
                title = '',
                    text = '',
                    icon = 'success',
                    timer = 3000
            } = values?.[0] || {};
            Swal.fire({
                title,
                text,
                icon,
                toast: true,
                position: 'bottom', // bottom-center
                showConfirmButton: false,
                timer,
                timerProgressBar: true,
                showClass: {
                    popup: 'animate__animated animate__slideInUp'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutDown'
                },
                didOpen: () => {
                    document.body.style.overflow = 'auto';
                    document.body.classList.remove('swal2-shown');
                    document.body.style.paddingRight = '0';
                }
            });
        }

        document.addEventListener('livewire:initialized', () => {
            Livewire.on('toast', (payload = {}) => showToast(payload));
        });
    </script>
</body>

</html>
