<aside x-show="sidebar" x-transition:enter="transition-all duration-300 ease-out"
    x-transition:enter-start="opacity-0 transform -translate-x-10"
    x-transition:enter-end="opacity-100 transform translate-x-0" x-transition:leave="transition-all duration-300 ease-in"
    x-transition:leave-start="opacity-100 transform translate-x-0"
    x-transition:leave-end="opacity-0 transform -translate-x-10" @resize.window="sidebar = window.innerWidth >= 1024"
    class="fixed top-0 ltr:left-0 rtl:right-0 z-20 flex flex-col flex-shrink-0 w-64 h-full pt-14 font-normal transition-all duration-300 lg:flex"
    aria-label="Sidebar">
    <div class="relative flex flex-col flex-1 min-h-0 pt-0 bg-white border-r border-gray-200">
        <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
            <div class="flex-1 px-3 space-y-1 bg-white divide-y divide-gray-200">


                <ul class="pb-2 space-y-2">
                    <li>
                        <x-sidebar-item route="adminOffers"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="18" width="18" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                    </svg>'
                            label="{{ trans('admin.offers') }}" />
                    </li>
                    <li>
                        <x-sidebar-item route="adminAddOns"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" height="18" width="18" fill="currentColor" viewBox="0 0 256 256"><path d="M208,32H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM64,72H192a8,8,0,0,1,0,16H64a8,8,0,0,1,0-16Zm56,112H64a8,8,0,0,1,0-16h56a8,8,0,0,1,0,16Zm16-48H64a8,8,0,0,1,0-16h72a8,8,0,0,1,0,16Zm64,32H184v16a8,8,0,0,1-16,0V168H152a8,8,0,0,1,0-16h16V136a8,8,0,0,1,16,0v16h16a8,8,0,0,1,0,16Z"></path></svg>'
                            label="{{ trans('admin.add_ons') }}" />
                    </li>
                    <li>
                        <x-sidebar-item route="adminBookings"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="18" width="18">
                                    <path fill-rule="evenodd"
                                        d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93Z"
                                        clip-rule="evenodd" />
                                    </svg>'
                            label="{{ trans('admin.bookings') }}" />
                    </li>
                    <li>
                        <x-sidebar-item route="adminCalendar"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" height="18" width="18" fill="currentColor" viewBox="0 0 256 256"><path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Zm0,48H48V48H72v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24Z"></path></svg>'
                            label="{{ trans('admin.calendar') }}" />
                    </li>
                    <li>
                        <x-sidebar-item route="adminPromoCodes"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" height="18" width="18" fill="currentColor" viewBox="0 0 256 256"><path d="M200,88V200a16,16,0,0,1-16,16H40a16,16,0,0,1-16-16V88A16,16,0,0,1,40,72H184A16,16,0,0,1,200,88Zm16-48H64a8,8,0,0,0,0,16H216V176a8,8,0,0,0,16,0V56A16,16,0,0,0,216,40Z"></path></svg>'
                            label="{{ trans('admin.promo_codes') }}" />
                    </li>
                    <li>
                        <x-sidebar-item route="admin.staff"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" height="18" width="18" fill="currentColor" viewBox="0 0 256 256"><path d="M117.25,157.92a60,60,0,1,0-66.5,0A95.83,95.83,0,0,0,3.53,195.63a8,8,0,1,0,13.4,8.74,80,80,0,0,1,134.14,0,8,8,0,0,0,13.4-8.74A95.83,95.83,0,0,0,117.25,157.92ZM40,108a44,44,0,1,1,44,44A44.05,44.05,0,0,1,40,108Zm210.7,87.63a8,8,0,0,0-10.4-4.8A79.83,79.83,0,0,0,168,176a8,8,0,0,0,0,16,95.78,95.78,0,0,1,82.7,37.63,8,8,0,0,0,10.4,4.8A8,8,0,0,0,250.7,195.63ZM168,152a60,60,0,1,0-60-60A60.07,60.07,0,0,0,168,152Zm0-104a44,44,0,1,1-44,44A44.05,44.05,0,0,1,168,48Z"></path></svg>'
                            label="{{ trans('admin.staff_management') }}" />
                    </li>
                </ul>
            </div>
        </div>
    </div>
</aside>

<div class="fixed inset-0 z-10 hidden bg-gray-900/50 dark:bg-gray-900/90" id="sidebarBackdrop"></div>
