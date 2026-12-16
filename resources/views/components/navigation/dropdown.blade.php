<native:pressable @press="requestToggle" ref="{{ $label }}" class="rounded-md bg-theme-secondary px-3 py-2">
    <native:row class="row items-center gap-2">
        <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-secondary" />
        <native:text class="text-sm font-semibold text-theme-on-secondary">{{ $label }}</native:text>
        <native:hs-icon name="chevron-down" size="16" tint="on-secondary" />
    </native:row>
</native:pressable>
