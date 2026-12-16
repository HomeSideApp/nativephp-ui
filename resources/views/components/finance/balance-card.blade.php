<native:pressable @press="requestDetail" ref="balance-card" class="w-full rounded-lg border border-theme-outline-variant bg-theme-surface p-4">
    <native:column class="w-full gap-1">
        <native:text class="text-xs text-theme-on-surface-variant">{{ $title }}</native:text>
        <native:text class="text-[32] font-extrabold {{ $tone === 'positive' ? 'text-theme-primary' : ($tone === 'negative' ? 'text-theme-destructive-text' : 'text-theme-on-surface') }}">{{ $amountLabel }}</native:text>
        @if ($subtitle !== '')
            <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
        @endif
    </native:column>
</native:pressable>
