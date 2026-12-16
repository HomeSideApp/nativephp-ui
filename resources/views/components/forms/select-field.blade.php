<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    <native:column class="w-full gap-0">
        <native:pressable @press="requestToggle" ref="{{ $label }}" class="w-full rounded-md border border-theme-outline-variant bg-theme-background px-3 py-3">
            <native:row class="w-full row items-center justify-between gap-2">
                <native:text class="text-sm {{ $selected !== '' ? 'text-theme-on-surface' : 'text-theme-on-surface-variant' }}">{{ $selected !== '' ? $selected : $placeholder }}</native:text>
                <native:hs-icon name="chevron-down" size="16" tint="on-surface-variant" />
            </native:row>
        </native:pressable>

        <native:popover :visible="$expanded" placement="bottom" @dismiss="dismiss" class="w-full">
        <native:column class="w-[320] gap-0 py-1">
            @foreach ($normalized as $index => $option)
                @php $isSelected = $option['id'] === $value; @endphp
                <native:pressable @press="choose({{ $index }})" ref="option-{{ $option['id'] }}" class="w-full px-3 py-2 {{ $isSelected ? 'bg-theme-secondary' : '' }}">
                    <native:row class="w-full row items-center justify-between gap-2">
                        <native:text class="text-sm {{ $isSelected ? 'font-semibold text-theme-primary' : 'text-theme-on-surface' }}">{{ $option['label'] }}</native:text>
                        @if ($isSelected)
                            <native:hs-icon name="check" size="16" tint="primary" />
                        @endif
                    </native:row>
                </native:pressable>
            @endforeach
        </native:column>
        </native:popover>
    </native:column>

    @if ($error !== '')
        <native:text class="text-xs text-theme-destructive-text">{{ $error }}</native:text>
    @endif
</native:column>
