<native:column class="w-full gap-2">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    @foreach ($normalized as $index => $option)
        <native:pressable @press="choose({{ $index }})" class="w-full rounded-md border border-theme-outline-variant bg-theme-surface p-3">
            <native:row class="w-full row items-center justify-between gap-2">
                <native:text class="text-base text-theme-on-surface">{{ $option['label'] }}</native:text>
                @if ($option['id'] === $value)
                    <native:hs-icon name="check" size="20" tint="primary" />
                @endif
            </native:row>
        </native:pressable>
    @endforeach

    @if ($error !== '')
        <native:text class="text-xs text-theme-destructive-text">{{ $error }}</native:text>
    @endif
</native:column>
