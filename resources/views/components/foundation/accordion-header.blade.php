<native:pressable @press="requestToggle" ref="{{ $title }}" class="w-full rounded-md {{ $expanded ? 'bg-theme-secondary' : 'bg-theme-surface' }} px-3 py-3">
    <native:row class="w-full row items-center justify-between gap-3">
        <native:row class="row items-center gap-3 flex-1">
            <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="primary" />
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($count !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $count }}</native:text>
            @endif
        </native:row>
        <native:hs-icon name="{{ $chevron }}" size="16" tint="{{ $expanded ? 'primary' : 'on-surface-variant' }}" />
    </native:row>
</native:pressable>
