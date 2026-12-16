<native:row class="w-full row items-center gap-2 rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
    <native:pressable @press="requestToggle" ref="{{ $participantId }}" class="flex-1">
        <native:row class="w-full row items-center gap-3">
            <native:column class="w-8 h-8 items-center justify-center rounded-full {{ $selected ? 'bg-theme-accent' : 'bg-theme-secondary' }}">
                <native:text class="text-xs font-semibold {{ $selected ? 'text-theme-on-accent' : 'text-theme-on-secondary' }}">{{ $initials }}</native:text>
            </native:column>
            <native:column class="gap-1 flex-1">
                <native:text class="text-sm font-semibold text-theme-on-surface">{{ $displayName }}</native:text>
                @if ($amountLabel !== '')
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $amountLabel }}</native:text>
                @endif
            </native:column>
            <native:hs-icon name="{{ $selected ? 'check-circle-2' : 'circle' }}" size="16" tint="{{ $selected ? 'primary' : 'on-surface-variant' }}" />
        </native:row>
    </native:pressable>
    @if ($removable)
        <native:pressable @press="requestRemove" ref="remove-{{ $participantId }}" class="rounded-md p-1">
            <native:hs-icon name="x" size="16" tint="on-surface-variant" label="Quitar participante" :decorative="false" />
        </native:pressable>
    @endif
</native:row>
