@php
    $headers = json_decode(html_entity_decode($headers), true);
    $content = json_decode(html_entity_decode($content), true);
    $current_locale = App::getLocale();
@endphp

<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                @foreach ($headers as $header)
                    <th scope="col" class="px-6 py-3">
                        {!! $header['label'] !!}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($content as $row)
                <tr class="bg-white border-b border-gray-200">
                    @foreach ($row as $item)
                        <td class="px-6 py-4 font-medium text-gray-900 {{ $item['class'] ?? '' }}">
                            @if (!empty($item['value']))
                                {!! $item['value'] !!}
                            @endif

                            @if (!empty($item['action']))
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($item['action'] as $action)
                                        <x-form.button label="{{ $action['label'] }}" variant="outlined"
                                            wire:click="{{ html_entity_decode($action['wire:click'] ?? '') }}"
                                            @click="{{ $action['@click'] ?? '' }}" />
                                    @endforeach
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
