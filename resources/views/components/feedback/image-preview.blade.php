<native:column class="w-full gap-2">
    <native:pressable @press="dismiss" ref="image-preview" class="w-full rounded-lg border border-theme-outline-variant bg-theme-secondary">
        @if ($source !== '')
            <native:image :src="$source" alt="{{ $alt }}" fit="cover" class="w-full h-40 rounded-lg" />
        @else
            <native:column class="w-full h-40 items-center justify-center rounded-lg">
                <native:hs-icon name="image" size="40" tint="on-surface-variant" />
            </native:column>
        @endif
    </native:pressable>
    @if ($canRemove)
        <native:pressable @press="requestRemove" ref="image-remove" class="row items-center justify-center rounded-md bg-theme-secondary px-3 py-2">
            <native:row class="row items-center justify-center gap-2">
                <native:hs-icon name="trash-2" size="16" tint="destructive-text" />
                <native:text class="text-sm font-semibold text-theme-destructive-text">Quitar</native:text>
            </native:row>
        </native:pressable>
    @endif
</native:column>
