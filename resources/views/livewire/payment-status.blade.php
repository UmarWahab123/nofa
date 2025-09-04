<div style="text-white">

    @php
        $messages = [
            'DOES_NOT_EXIST' => [
                'title' => trans('landing.booking_not_exist'),
                'description' => trans('landing.booking_not_exist_desc'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        height="100" width="100">
                        <path
                            d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                        <path fill-rule="evenodd"
                            d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z"
                            clip-rule="evenodd" />
                    </svg>',
            ],
            'PAID' => [
                'title' => trans('landing.booking_paid'),
                'description' => str_replace(
                    ':payment_reference',
                    $transaction_info->payment_reference_id ?? '',
                    trans('landing.booking_paid_desc'),
                ),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
              height="100" width="100">
                        <path fill-rule="evenodd"
                            d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                            clip-rule="evenodd" />
                        </svg>',
            ],
            'EXPIRED' => [
                'title' => trans('landing.booking_expired'),
                'description' => trans('landing.booking_expired_desc'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                 height="100" width="100">
                        <path fill-rule="evenodd"
                            d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-2.625 6c-.54 0-.828.419-.936.634a1.96 1.96 0 0 0-.189.866c0 .298.059.605.189.866.108.215.395.634.936.634.54 0 .828-.419.936-.634.13-.26.189-.568.189-.866 0-.298-.059-.605-.189-.866-.108-.215-.395-.634-.936-.634Zm4.314.634c.108-.215.395-.634.936-.634.54 0 .828.419.936.634.13.26.189.568.189.866 0 .298-.059.605-.189.866-.108.215-.395.634-.936.634-.54 0-.828-.419-.936-.634a1.96 1.96 0 0 1-.189-.866c0-.298.059-.605.189-.866Zm-4.34 7.964a.75.75 0 0 1-1.061-1.06 5.236 5.236 0 0 1 3.73-1.538 5.236 5.236 0 0 1 3.695 1.538.75.75 0 1 1-1.061 1.06 3.736 3.736 0 0 0-2.639-1.098 3.736 3.736 0 0 0-2.664 1.098Z"
                            clip-rule="evenodd" />
                    </svg>',
            ],
            'WAITING' => [
                'title' => trans('landing.booking_waiting_payment'),
                'description' => trans('landing.booking_waiting_payment_desc'),
            ],
        ];
    @endphp


    <div>
        <div class="px-4 xl:container">
            <!-- Section Title -->
            <div class="flex flex-col gap-4 items-center wow fadeInUp relative mx-auto mb-12 max-w-[620px] pt-6 text-center md:mb-20 lg:pt-16"
                data-wow-delay=".2s">

                {!! $messages[$status]['icon'] !!}

                <h2 class="mb-5 text-3xl font-semibold sm:text-4xl md:text-[50px] md:leading-[60px]">
                    {{ $messages[$status]['title'] }}</h2>
                <p class="text-base text-dark-text"> {!! $messages[$status]['description'] !!}</p>

                @if ($status == 'WAITING')
                    <x-form.button label="{{ trans('generic.pay_now') }}" wire:click="generate_payment_url" />
                @endif
            </div>
        </div>
    </div>
</div>
