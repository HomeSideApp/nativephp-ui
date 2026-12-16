<native:column class="w-full gap-2">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    @foreach ($rows as $row)
        <native:row class="w-full row items-center gap-2">
            @foreach ($row as $color)
                @php $isSelected = $color['hex'] === $selectedHex; @endphp
                <native:pressable @press="choose({{ $color['index'] }})" ref="{{ $color['label'] }}" class="flex-1 h-8 items-center justify-center rounded-md {{ $isSelected ? 'border-2 border-theme-on-surface' : '' }} bg-[{{ $color['hex'] }}]">
                    @if ($isSelected)
                        <native:hs-icon name="check" size="16" tint="#FFFFFF" label="{{ $color['label'] }}" :decorative="false" />
                    @endif
                </native:pressable>
            @endforeach
        </native:row>
    @endforeach
</native:column>
