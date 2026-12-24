<native:row class="w-full row items-center justify-between gap-2">
    <native:column class="gap-1 flex-1">
        <native:text class="text-lg font-bold text-theme-on-surface">{{ $title }}</native:text>
        @if ($description !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $description }}</native:text>
        @endif
        @if ($subtitle !== '')
            <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
        @endif
    </native:column>
    @if ($canDismiss)
        <native:pressable @press="dismiss" ref="sheet-dismiss" class="rounded-md p-1">
            <native:row class="row items-center justify-center">
                <native:hs-icon name="x" size="20" tint="on-surface-variant" label="Cerrar" :decorative="false" />
            </native:row>
        </native:pressable>
    @endif
</native:row>
