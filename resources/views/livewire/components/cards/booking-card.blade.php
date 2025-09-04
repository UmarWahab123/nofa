<div x-data="{ menu: '' }" class="border p-4 rounded-lg">
    <div class="flex gap-4 flex-col lg:flex-row">
        <img src="https://c02.purpledshub.com/uploads/sites/62/2018/06/GettyImages-563249211-1-8081d9b.jpg?webp=1&w=1200"
            class="w-[100px]! h-[100px]! object-cover rounded-md" />
        <div class="flex-1">
            <h2 class="">{{ $booking->ordered_items[0]->offer->name }}</h2>
            <p>

                @if (!empty($booking->refunded_at))
                    <span class="bg-yellow-500 uppercase text-2xs px-2 py-1 rounded-full text-white">Refunded</span>
                @elseif (!empty($booking->cancelled_at))
                    <span class="bg-red-500 uppercase text-2xs px-2 py-1 rounded-full text-white">Cancelled</span>
                @elseif (empty($booking->paid_at))
                    <span class="bg-gray-500 uppercase text-2xs px-2 py-1 rounded-full text-white">Waiting
                        payment</span>
                @elseif (!empty($booking->paid_at))
                    <span class="bg-tertiary uppercase text-2xs px-2 py-1 rounded-full text-white">Confirmed</span>
                @endif
                <span class="text-sm opacity-75">Reference #{{ $booking->payment_reference }}</span>
            </p>

            <div class="flex mt-6 opacity-50">
                @php
                    $date_time = \App\Services\DateTimeExtensions::format_date_time(
                        $booking->booked_on,
                        $booking->end_date ?? '',
                        $booking->time_id ?? 'standard_check_in_out',
                    );
                @endphp

                <div class="flex gap-2">
                    <div class="mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16"
                            color="#000000" fill="none">
                            <path d="M16 2V6M8 2V6" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22"
                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M3 10H21" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z"
                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <p class="text-sm flex-1">{{ $date_time['formatted'] }}</p>
                </div>
            </div>
        </div>

        <div @mouseenter="if (menu !== 'booking_menu') menu = 'booking_menu'" @mouseleave="menu = null"
            class="cursor-pointer">
            <x-form.button>
                <div class="flex items-center gap-2">
                    <span>Menu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" height="14" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </x-form.button>
            <x-dropdown dropdownId="booking_menu"
                class="mt-4 text-black w-[250px]! shadow-xl! p-0! py-2! ltr:right-6 rtl:left-6">
                <ul class="space-y-1 text-sm">
                    <a
                        href="{{ route('bookingDetails', ['order_reference' => $booking->payment->order_reference_id]) }}">
                        <li class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                            View Details
                        </li>
                    </a>
                    <li wire:click="email_booking_details"
                        class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer">
                        <span wire:loading.remove> Send invoice to email</span>
                        <span wire:loading>Loading...</span>
                    </li>
                    <li @click="modal = {{ $booking->id }}; booking = {{ $booking }};"
                        class="flex items-center gap-2 hover:bg-gray-200 px-3 py-2 cursor-pointer text-red-500 font-bold">
                        Cancel this booking
                    </li>
                </ul>
            </x-dropdown>
        </div>
    </div>

    <x-alert-dialog modalId="{{ $booking->id }}" btn:wire:confirm="cancel_booking({{ $booking->id }})">
        <p>
            {!! str_replace(
                ':number',
                "<span class='font-bold'>$booking->payment_reference</span>",
                trans('landing.cancellation_confirmation_desc'),
            ) !!}
        </p>
    </x-alert-dialog>
</div>
