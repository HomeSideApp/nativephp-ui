<native:row class="w-full row items-center gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
    <native:pressable @press="requestOpen" ref="{{ $itemId }}" class="flex-1">
        <native:row class="w-full row items-center gap-3">
            <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                <native:hs-icon name="{{ $icon }}" size="16" tint="primary" />
            </native:column>
            <native:column class="gap-1 flex-1">
                <native:text class="text-sm font-semibold text-theme-on-surface">{{ $filename }}</native:text>
                @if ($sizeLabel !== '')
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $sizeLabel }}</native:text>
                @endif
            </native:column>
            @if ($status === 'uploading')
                <native:activity-indicator />
            @elseif ($status === 'error')
                <native:hs-icon name="alert-circle" size="16" tint="destructive-text" />
            @elseif ($status === 'ready')
                <native:hs-icon name="check-circle-2" size="16" tint="primary" />
            @endif
        </native:row>
    </native:pressable>
    <native:pressable @press="requestRemove" ref="remove-{{ $itemId }}" class="rounded-md p-1">
        <native:hs-icon name="x" size="16" tint="on-surface-variant" label="Quitar adjunto" :decorative="false" />
    </native:pressable>
</native:row>
