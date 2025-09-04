<div>
    <div class="border p-6 rounded-md mb-8">
        <div class="container space-y-6" x-data="{ modal: false }">
            <div>
                <h3 class="font-bold text-lg">{{ trans('landing.your_bookings') }}</h3>
                <p>View and manage your upcoming reservations</p>
            </div>

            @error('general_error')
                <x-status-card status="error" message="{{ $message }}" />
            @enderror

            <div class="space-y-4">
                @foreach ($bookings->items() as $index => $booking)
                    @livewire('components.cards.booking-card', [
                        'booking' => $booking,
                    ])

                    {{-- <x-card class="bg-gray-100 p-4 rounded-md border-0 !h-[200px]"
                        loadingTarget="cancel_booking({{ $booking->id }})">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-bold">
                                    #{{ $booking->payment_reference }}
                                </p>
                                @if (!empty($booking->cancelled_at))
                                    <p class="text-red-500 text-xs uppercase">
                                        {{ trans('landing.cancelled') }}
                                    </p>
                                @endif
                            </div>
                            <x-form.button id="dropdownDefaultButton-{{ $index }}"
                                data-dropdown-toggle="dropdown-{{ $index }}" label="{{ trans('generic.menu') }}"
                                buttonClass="border" />
                            <div id="dropdown-{{ $index }}"
                                class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44">
                                <ul class="py-2 text-sm text-gray-700"
                                    aria-labelledby="dropdownDefaultButton-{{ $index }}">
                                    @if (empty($booking->cancelled_at))
                                        <li>
                                            <a @click="modal = {{ $booking->id }}; booking = {{ $booking }};"
                                                class="cursor-pointer block px-4 py-2 text-red-500 hover:bg-red-500 hover:text-white">
                                                {{ trans('landing.cancel_this_booking') }}
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('bookingDetails', ['order_reference' => $booking->payment->order_reference_id]) }}"
                                            class="cursor-pointer block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            {{ trans('landing.view_details') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <x-divider />
                        @if (!empty($booking->ordered_items[0]->offer->name))
                            <p>
                                {{ $booking->ordered_items[0]->offer->name }}
                            </p>
                        @endif
                    </x-card>
                    <x-alert-dialog modalId="{{ $booking->id }}"
                        btn:wire:confirm="cancel_booking({{ $booking->id }})">
                        <p>
                            {!! str_replace(
                                ':number',
                                "<span class='font-bold'>$booking->payment_reference</span>",
                                trans('landing.cancellation_confirmation_desc'),
                            ) !!}
                        </p>
                    </x-alert-dialog> --}}
                @endforeach
            </div>
        </div>
    </div>
    <div></div>
</div>
