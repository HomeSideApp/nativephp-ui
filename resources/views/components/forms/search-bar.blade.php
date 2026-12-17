<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif
    @if ($compact)
        <native:row class="w-full h-11 row items-center gap-2 rounded-lg border border-theme-outline-variant bg-theme-surface px-3">
            <native:hs-icon name="{{ $icon }}" size="18" tint="on-surface-variant" />
            <native:bare-text-input
                class="flex-1"
                value="{{ $value }}"
                placeholder="{{ $placeholder }}"
                :disabled="! $enabled"
                @change="handleChange"
                @submit="handleSubmit"
            />
            @if ($value !== '' && $enabled)
                <native:pressable @press="requestClear" class="row items-center justify-center rounded-full p-1">
                    <native:hs-icon name="x" size="16" tint="on-surface-variant" label="Limpiar búsqueda" :decorative="false" />
                </native:pressable>
            @endif
            @if ($loading)
                <native:activity-indicator />
            @endif
        </native:row>
    @else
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
    @endif
</native:column>
