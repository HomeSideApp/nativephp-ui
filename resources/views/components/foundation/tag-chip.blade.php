<native:pressable @press="press" ref="{{ $chipId }}" class="rounded-full {{ $selected ? 'bg-theme-accent' : 'bg-theme-secondary' }} px-2 py-1">
    <native:row class="row items-center gap-1">
        @if ($selected)
            <native:hs-icon name="check" size="12" tint="on-accent" />
        @endif
        <native:text class="text-xs font-semibold {{ $selected ? 'text-theme-on-accent' : 'text-theme-on-secondary' }}">{{ $label }}</native:text>
        @if ($removable)
            <native:pressable @press="remove" ref="remove-{{ $chipId }}" class="rounded-full p-1">
                <native:hs-icon name="x" size="12" tint="on-surface-variant" label="Quitar filtro" :decorative="false" />
            </native:pressable>
        @endif
    </native:row>
</native:pressable>
