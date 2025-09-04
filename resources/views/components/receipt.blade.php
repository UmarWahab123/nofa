@php
    $invoice_items = json_decode(html_entity_decode($attributes->get('invoice_items')), true);
    $current_locale = App::getLocale();
@endphp

@if (!empty($invoice_items['items']))
    <table class="w-full text-left text-sm text-gray-600">
        <tbody>
            @foreach ($invoice_items['items'] as $item)
                <tr class="bg-white hover:bg-gray-50">
                    <td class="py-3 bold w-1/2">
                        {{ $item['label'] }}

                        @if ($item['has_price_variation'] ?? false)
                            ({{ trans("generic.{$item['age_group']}") }})
                        @endif

                        <br>
                        @if (!empty($item['description']))
                            <span class="text-xs uppercase opacity-50">{{ $item['description'] }}</span>
                        @endif
                    </td>
                    <td class="py-3 w-1/2 text-right">
                        @if ($item['amount'] == 0)
                            <span class="uppercase text-tertiary">{{ trans('generic.free') }}</span>
                        @else
                            <x-amount amount="{{ number_format($item['amount']) }}"
                                class="justify-end {{ $item['mode'] ?? '' == 'deduct' ? 'text-red-500' : '' }}" />
                        @endif
                    </td>
                </tr>
                @if (!empty($item['sub_items']))
                    @foreach ($item['sub_items'] as $sub)
                        <tr class="bg-white hover:bg-gray-50">
                            <td class="py-3 bold w-3/4 pl-3">
                                <p class="flex gap-1">
                                    <svg class="mt-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        width="20" height="20" color="#000000" fill="none">
                                        <path
                                            d="M4 3V5.07692C4 7.07786 4 8.07833 4.14533 8.91545C4.94529 13.5235 8.90656 17.1376 13.9574 17.8674C14.8749 18 16.8068 18 19 18"
                                            stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M17 21C17.6068 20.4102 20 18.8403 20 18C20 17.1597 17.6068 15.5898 17 15"
                                            stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    <span class="flex-1">{{ $sub['label'] }}</span>
                                </p>
                            </td>
                            @if (!empty($sub['amount']))
                                <td class="py-3 w-1/4 text-right">
                                    @if ($sub['amount'] == 0)
                                        <span class="uppercase text-tertiary">{{ trans('generic.free') }}</span>
                                    @else
                                        <x-amount amount="{{ number_format($sub['amount']) }}" class="justify-end" />
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>
    <x-divider />
    <div class="flex justify-between">
        <h1 class="bold text-xl uppercase">{{ trans('generic.total') }}</h1>
        <h1 class="bold text-xl"><x-amount amount="{{ number_format($invoice_items['total']) }}" /></h1>
    </div>
@endif
