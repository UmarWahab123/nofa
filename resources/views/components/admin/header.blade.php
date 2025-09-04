<nav class="fixed z-30 w-full bg-white border-b border-gray-200">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">

            <div class="flex items-center justify-start">
                <div @click="sidebar = !sidebar" class="p-1 rounded-md hover:bg-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="24" height="24" class="block lg:hidden cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </div>
                <a href="/" class="flex ml-2">
                    <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap">
                        {{ trans('meta.title') }}
                    </span>
                </a>
            </div>

            <div class="flex gap-4">
                {{-- <x-locale-selector  /> --}}
                <div class="flex items-center ml-3" x-data="{ dropdown: false }">
                    <button type="button" @click="dropdown = !dropdown"
                        class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
                        id="user-menu-button-2" aria-expanded="false">
                        <span class="sr-only">Open user menu</span>
                        <img class="w-8 h-8 rounded-full" src="/images/avatar.jpg" alt="user photo">
                    </button>

                    {{-- <x-dropdown class="top-[50px] ltr:right-[30px] rtl:left-[30px]">
                        @if (Auth::check())
                            <div class="px-4 py-3" role="none">
                                <p class="text-sm text-gray-900" role="none">
                                    {{ Auth::user()->name ?? '' }}
                                </p>
                                <p class="text-sm font-medium text-gray-900 truncate " role="none">
                                    {{ Auth::user()->email ?? '' }}
                                </p>
                            </div>
                            <ul class="py-1" role="none">
                                <li>
                                    <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                        {{ trans('generic.sign_out') }}
                                    </a>
                                </li>
                            </ul>
                        @endif
                    </x-dropdown> --}}
                </div>
            </div>
        </div>
    </div>
</nav>
