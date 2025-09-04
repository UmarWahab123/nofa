<div class="mt-24 flex flex-col items-center justify-center py-6">
    <div class="max-w-[500px] px-4 container space-y-4">

        @if (!empty($booking->refunded_at))
            <p class="border-yellow-800/50! text-yellow-800/80 border p-2 rounded-md text-sm">
                This booking has been refunded.
            </p>
        @elseif (!empty($booking->cancelled_at))
            <p class="border-red-800/50! text-red-800/80 border p-2 rounded-md text-sm">
                This booking has been cancelled.
            </p>
        @elseif (empty($booking->paid_at))
            <p class="border-gray-500/50! text-gray-500/80 border p-2 rounded-md text-sm">
                This booking is waiting for payment.
            </p>
        @elseif (!empty($booking->paid_at))
            <p class="border-tertiary/50! text-tertiary/80 border p-2 rounded-md text-sm">
                This booking has been paid successfully.
            </p>
        @endif

        <img src="https://live.worldtourismforum.net/uploads/safari-destinations-2025.jpg"
            class="h-[200px]! w-full object-cover rounded-md" />

        <x-card>
            <x-receipt invoice_items="{{ $transaction->invoice }}" />
        </x-card>
        <x-card class="space-y-4">
            <div>
                <h2>
                    Booked by
                </h2>
                <p>{{ $booker->name }}</p>
            </div>

            <div>
                <h2>
                    Date and Time
                </h2>

                @php
                    $date_time = \App\Services\DateTimeExtensions::format_date_time(
                        $booking->booked_on,
                        $booking->end_date ?? '',
                        $booking->time_id ?? 'standard_check_in_out',
                    );
                @endphp
                <p>{{ $date_time['formatted'] }}</p>
            </div>

            @if (!empty($booking->paid_at))
                <div>
                    <h2>
                        Paid at
                    </h2>
                    <p>{{ \Carbon\Carbon::parse($transaction->paid_at)->format('F j, Y h:m A') }}</p>
                </div>
            @endif

            @if (!empty($booking->cancelled_at))
                <div>
                    <h2>
                        Cancelled at
                    </h2>
                    <p>{{ \Carbon\Carbon::parse($transaction->cancelled_at)->format('F j, Y h:m A') }}</p>
                </div>
            @endif


            @if (!empty($booking->refunded_at))
                <div>
                    <h2>
                        Refunded at
                    </h2>
                    <p>{{ \Carbon\Carbon::parse($transaction->refunded_at)->format('F j, Y h:m A') }}</p>
                </div>
            @endif


            <div>
                <h2>
                    Booked at
                </h2>
                <p>{{ \Carbon\Carbon::parse($transaction->created_at)->format('F j, Y h:m A') }}</p>
            </div>

            <div>
                <h2>
                    Payment Reference
                </h2>
                <p>{{ $transaction->payment_reference_id }}</p>
            </div>

            <div>
                <h2>
                    Order Reference
                </h2>
                <p>{{ $transaction->order_reference_id }}</p>
            </div>
        </x-card>
    </div>
</div>
