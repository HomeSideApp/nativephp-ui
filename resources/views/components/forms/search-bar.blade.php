<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif
    <native:row class="w-full row items-center gap-2">
        <native:outlined-text-input
            class="flex-1"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            leading-icon="{{ $icon }}"
            :disabled="! $enabled"
            @change="handleChange"
            @submit="handleSubmit"
        />
        @if ($value !== '' && $enabled)
            <native:pressable @press="requestClear" class="row items-center justify-center rounded-full p-2">
                <native:hs-icon name="x" size="20" tint="on-surface-variant" label="Limpiar búsqueda" :decorative="false" />
            </native:pressable>
        @endif
        @if ($loading)
            <native:activity-indicator />
        @endif
    </native:row>
</native:column>
