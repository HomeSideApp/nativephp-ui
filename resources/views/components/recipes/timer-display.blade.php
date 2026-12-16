<native:column class="w-full column items-center gap-2">
    @if ($label !== '')
        <native:text class="text-xs font-semibold uppercase text-theme-on-surface-variant">{{ $label }}</native:text>
    @endif
    <native:text class="text-[32] font-bold text-theme-on-surface">{{ $formatted }}</native:text>
    <native:row class="row items-center gap-2">
        @if ($running)
            <native:pressable @press="requestPause" ref="timer-pause" class="rounded-md bg-theme-secondary px-3 py-2">
                <native:row class="row items-center gap-1">
                    <native:hs-icon name="clock" size="16" tint="on-secondary" />
                    <native:text class="text-sm font-semibold text-theme-on-secondary">Pausar</native:text>
                </native:row>
            </native:pressable>
        @else
            <native:pressable @press="requestStart" ref="timer-start" class="rounded-md bg-theme-primary px-3 py-2 {{ $remainingSeconds <= 0 ? 'opacity-50' : '' }}">
                <native:row class="row items-center gap-1">
                    <native:hs-icon name="play" size="16" tint="on-primary" />
                    <native:text class="text-sm font-semibold text-theme-on-primary">Iniciar</native:text>
                </native:row>
            </native:pressable>
        @endif
        <native:pressable @press="requestReset" ref="timer-reset" class="rounded-md bg-theme-secondary px-3 py-2">
            <native:row class="row items-center gap-1">
                <native:hs-icon name="rotate-ccw" size="16" tint="on-secondary" />
                <native:text class="text-sm font-semibold text-theme-on-secondary">Reiniciar</native:text>
            </native:row>
        </native:pressable>
    </native:row>
</native:column>
