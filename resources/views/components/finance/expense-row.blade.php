<native:pressable @press="requestOpen" ref="{{ $expenseId }}" class="w-full rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
    <native:row class="w-full row items-center gap-3">
        <native:column class="w-10 h-10 items-center justify-center rounded-lg bg-theme-secondary">
            <native:hs-icon name="{{ $iconName }}" size="20" tint="primary" />
        </native:column>
        <native:column class="gap-1 flex-1">
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($meta !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $meta }}</native:text>
            @endif
        </native:column>
        @if ($pending)
            <native:hs-icon name="clock" size="16" tint="on-surface-variant" />
        @endif
        <native:text class="text-base font-bold {{ $tone === 'income' ? 'text-theme-primary' : ($tone === 'neutral' ? 'text-theme-on-surface' : 'text-theme-on-surface') }}">{{ $amountLabel }}</native:text>
    </native:row>
</native:pressable>
