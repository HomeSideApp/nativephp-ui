<native:pressable @press="press" ref="{{ $settingId }}" class="w-full bg-theme-surface px-4 py-3 {{ $enabled ? '' : 'opacity-50' }}">
    <native:row class="w-full row items-center gap-3">
        @if ($iconName !== '')
            <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
            </native:column>
        @endif
        <native:column class="gap-1 flex-1">
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($subtitle !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
            @endif
        </native:column>
        @if ($valueLabel !== '')
            <native:text class="text-xs font-semibold text-theme-on-surface-variant">{{ $valueLabel }}</native:text>
        @endif
        <native:hs-icon name="chevron-right" size="16" tint="on-surface-variant" />
    </native:row>
</native:pressable>
