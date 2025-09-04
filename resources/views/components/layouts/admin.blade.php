<!doctype html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir={{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}>

<head>
    <title>{{ session('page_title') ?? trans('meta.title') }}</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="/images/favicon.png" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <meta name="robots" content="noindex, nofollow">

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    @livewireStyles
</head>

<body class="bg-gray-50">

    <div x-data="{ sidebar: window.innerWidth >= 1024 }">
        <x-admin.header />
        <div class="flex pt-14 overflow-hidden">
            <x-admin.sidebar />
            <div id="main-content" class="w-full bg-gray-50 ltr:lg:ml-64 rtl:lg:mr-64">
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>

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
