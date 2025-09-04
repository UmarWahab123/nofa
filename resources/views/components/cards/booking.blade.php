@php
    $booking = json_decode(html_entity_decode($booking));
@endphp

<div x-data="{ menu: '' }" class="bg-gray-200 p-4 rounded-lg">
    <div class="flex flex-col lg:flex-row justify-between">
        <div class="space-y-2">
            <p class="flex items-center gap-1 font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="16"
                    width="16">
                    <path fill-rule="evenodd"
                        d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                        clip-rule="evenodd" />
                </svg>
                {{ $booking->booked_by->name }}
            </p>
            <p class="flex items-center gap-1 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="16"
                    width="16">
                    <path
                        d="M19.5 22.5a3 3 0 0 0 3-3v-8.174l-6.879 4.022 3.485 1.876a.75.75 0 1 1-.712 1.321l-5.683-3.06a1.5 1.5 0 0 0-1.422 0l-5.683 3.06a.75.75 0 0 1-.712-1.32l3.485-1.877L1.5 11.326V19.5a3 3 0 0 0 3 3h15Z" />
                    <path
                        d="M1.5 9.589v-.745a3 3 0 0 1 1.578-2.642l7.5-4.038a3 3 0 0 1 2.844 0l7.5 4.038A3 3 0 0 1 22.5 8.844v.745l-8.426 4.926-.652-.351a3 3 0 0 0-2.844 0l-.652.351L1.5 9.589Z" />
                </svg>
                {{ $booking->booked_by->email }}
            </p>
            <p class="flex items-center gap-1 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" height="16" width="16">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                </svg>
                {{ $booking->payment_reference }}
            </p>
            <p class="flex items-center gap-1 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="16"
                    width="16">
                    <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                    <path fill-rule="evenodd"
                        d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z"
                        clip-rule="evenodd" />
                </svg>


                {{ $booking->payment->amount }} {{ trans('generic.SAR') }}
            </p>
        </div>
        <div
            class="flex flex-row lg:flex-col mt-8 lg:mt-0 sm:items-center items-end justify-between dark:text-gray-400">
            <div>
                <p class="text-left lg:text-right text-xs">{{ trans('admin.paid_at') }}</p>
                <p class="text-left lg:text-right text-sm">
                    {{ \Carbon\Carbon::parse($booking->payment->paid_at)->format('F j, Y') }}
                </p>
            </div>

            <x-form.button @click="menu = 'booking_card_menu'" type="button">
                <div class="flex items-center">
                    {{ trans('admin.menu') }}
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </div>
            </x-form.button>
            <x-dropdown dropdownId="booking_card_menu"
                class="!bg-gray-900 ltr:right-[100px] rtl:left-[100px] !absolute">
                <ul class="relative overflow-hidden py-2 text-sm text-gray-700 dark:text-gray-200">

                    <div class="absolute inset-0 top-0 bottom-0 left-0 right-0 bg-black bg-opacity-50 z-[100]"
                        wire:loading wire:target="update_status, confirm_refund" id="loading-overlay">
                        <div class="flex items-center justify-center h-full">
                            <div
                                class="w-8 h-8 border-2 border-t-transparent border-blue-500 rounded-full animate-spin">
                            </div>
                        </div>
                    </div>

                    @if ($booking->attendance_status == 'cancelled')
                        @if (empty($booking->refund_claimed_at))
                            <li>
                                <a wire:click="confirm_refund({{ $booking->id }})"
                                    class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white flex gap-1 items-center cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        height="16" width="16">
                                        <path
                                            d="M7.493 18.5c-.425 0-.82-.236-.975-.632A7.48 7.48 0 0 1 6 15.125c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75A.75.75 0 0 1 15 2a2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23h-.777ZM2.331 10.727a11.969 11.969 0 0 0-.831 4.398 12 12 0 0 0 .52 3.507C2.28 19.482 3.105 20 3.994 20H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 0 1-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227Z" />
                                    </svg>
                                    {{ trans('admin.confirm_refund') }}
                                </a>
                            </li>
                        @endif
                    @elseif ($booking->attendance_status != 'present')
                        <li>
                            <a wire:click="update_status({{ $booking->id }}, 'present')"
                                class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white flex gap-1 items-center cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    height="16" width="16">
                                    <path
                                        d="M7.493 18.5c-.425 0-.82-.236-.975-.632A7.48 7.48 0 0 1 6 15.125c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75A.75.75 0 0 1 15 2a2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23h-.777ZM2.331 10.727a11.969 11.969 0 0 0-.831 4.398 12 12 0 0 0 .52 3.507C2.28 19.482 3.105 20 3.994 20H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 0 1-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227Z" />
                                </svg>
                                {{ trans('admin.mark_as_present') }}
                            </a>
                        </li>
                    @elseif ($booking->attendance_status != 'absent')
                        <li>
                            <a wire:click="update_status({{ $booking->id }}, 'absent')"
                                class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white flex gap-1 items-center cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    height="16" width="16">
                                    <path fill-rule="evenodd"
                                        d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ trans('admin.mark_as_absent') }}
                            </a>
                        </li>
                    @endif

                    <x-divider />
                    <li>
                        <script>
                            function copyText() {
                                const textToCopy = "{{ $booking->payment->payment_reference_id }}";

                                const tempInput = document.createElement("input");
                                tempInput.value = textToCopy;
                                document.body.appendChild(tempInput);

                                tempInput.select();
                                tempInput.setSelectionRange(0, 99999);

                                document.execCommand("copy");
                                document.body.removeChild(tempInput);

                                alert("{{ trans('admin.copied_payment_reference') }}: " + textToCopy);
                            }
                        </script>
                        <p onclick="copyText()"
                            class="block px-4 py-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                            {{ $booking->payment->payment_reference_id }} |
                            {{ trans('admin.copy_payment_reference') }}
                        </p>
                    </li>

                    <a
                        href="{{ route('bookingDetails', ['order_reference' => $booking->payment->order_reference_id]) }}">
                        <li>
                            <p
                                class="block px-4 py-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                View details
                            </p>
                        </li>
                    </a>


                </ul>
            </x-dropdown>
        </div>
    </div>
    <x-divider class="my-4 opacity-50" />
    <div class="flex gap-3 space-between">
        @php
            $booked_times = !empty($booking->booked_times) ? explode(',', $booking->booked_times) : [];
        @endphp
        <div class="">
            <p class="text-sm leading-[2.5]">
                @php
                    $attendance = [
                        'waiting' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                        'absent' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                        'present' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                    ];
                @endphp
                <span
                    class="{{ $attendance[$booking->attendance_status] }} text-xs font-medium me-2 px-2.5 py-0.4 rounded-sm uppercase">{{ trans('admin.' . strtolower($booking->attendance_status)) }}</span>
                @if (!empty($booking->refund_claimed_at))
                    <span
                        class="{{ $attendance['PRESENT'] }} text-xs font-medium me-2 px-2.5 py-0.4 rounded-sm uppercase">{{ trans('admin.refunded') }}</span>
                @endif

                @php
                    $date_time = \App\Services\DateTimeExtensions::format_date_time(
                        $booking->booked_on,
                        $booking->end_date ?? '',
                        $booking->time_id,
                    );
                    $message = trans('admin.booking_description');
                    $message = str_replace(':date_time', $date_time['formatted'], $message);
                @endphp

                {!! $message !!}


            </p>
            <p class="text-sm">
                @if ($booking->attendance_status == 'CANCELLED')
                    @php
                        $refund_info = \App\Services\BookingUtils::determine_refund_eligibility(
                            $booking,
                            $booking->cancelled_on,
                        );

                        $message = trans('admin.cancellation_description');
                        $message = str_replace(':hours', (int) $refund_info['remaining'], $message);
                        $message = str_replace(
                            ':amount',
                            number_format($refund_info['amount'], 2) . ' ' . trans('generic.SAR'),
                            $message,
                        );
                    @endphp

                    {{ $message }}
                @endif
            </p>
        </div>

    </div>
</div>
