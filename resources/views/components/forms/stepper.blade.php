<native:row class="w-full row items-center justify-between gap-2">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif
    <native:row class="row items-center rounded-md border border-theme-outline-variant bg-theme-background">
        @if ($disabled || $value <= $min)
            <native:column class="w-9 h-9 items-center justify-center opacity-50">
                <native:hs-icon name="minus" size="16" tint="on-surface" />
            </native:column>
        @else
            <native:pressable @press="decrement" ref="decrement" class="w-9 h-9 items-center justify-center">
                <native:hs-icon name="minus" size="16" tint="on-surface" />
            </native:pressable>
        @endif

        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $value }}</native:text>

        @if ($disabled || $value >= $max)
            <native:column class="w-9 h-9 items-center justify-center opacity-50">
                <native:hs-icon name="plus" size="16" tint="on-surface" />
            </native:column>
        @else
            <native:pressable @press="increment" ref="increment" class="w-9 h-9 items-center justify-center">
                <native:hs-icon name="plus" size="16" tint="on-surface" />
            </native:pressable>
        @endif
    </native:row>
</native:row>
