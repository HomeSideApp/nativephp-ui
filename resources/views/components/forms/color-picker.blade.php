<native:column class="w-full gap-2">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    @foreach ($rows as $row)
        <native:row class="w-full row items-center gap-2">
            @foreach ($row as $color)
                @php $isSelected = $color['hex'] === $selectedHex; @endphp
                <native:pressable @press="choose({{ $color['index'] }})" ref="{{ $color['label'] }}" class="flex-1 rounded-lg border-2 {{ $isSelected ? 'border-theme-primary' : 'border-theme-surface' }} p-[2]">
                    <native:column class="w-full h-8 rounded-md bg-[{{ $color['hex'] }}]"></native:column>
                </native:pressable>
            @endforeach
        </native:row>
    @endforeach
</native:column>
