{{-- The main card area and the menu button are siblings (not nested
     pressables) so the gear always receives its own taps. --}}
<native:column class="w-full gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-4">
    <native:row class="w-full row items-start justify-between gap-2">
        <native:pressable @press="requestOpen" @longPress="requestMenu" ref="{{ $listId }}" class="flex-1">
            <native:row class="w-full row items-center gap-2">
                @if ($tintDot !== '')
                    <native:column class="w-[10] h-[10] rounded-full bg-[{{ $tintDot }}]"></native:column>
                @endif
                <native:column class="gap-1 flex-1">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                    @if ($scopeLabel !== '')
                        <native:row class="row items-center rounded-full bg-theme-secondary px-2 py-1">
                            <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $scopeLabel }}</native:text>
                        </native:row>
                    @endif
                </native:column>
            </native:row>
        </native:pressable>

        <native:pressable @press="requestMenu" ref="menu-{{ $listId }}" class="rounded-md p-2">
            <native:row class="row items-center justify-center">
                <native:hs-icon name="sliders-horizontal" size="16" tint="on-surface-variant" label="Opciones de lista" :decorative="false" />
            </native:row>
        </native:pressable>
    </native:row>

    @if ($showProgress)
        <native:row class="w-full row items-center justify-between gap-2">
            @if ($isEmpty)
                <native:text class="text-xs text-theme-on-surface-variant">Lista vacía</native:text>
            @elseif ($isComplete)
                <native:row class="row items-center gap-1">
                    <native:hs-icon name="check-circle-2" size="16" tint="primary" />
                    <native:text class="text-xs font-semibold text-theme-primary">Completada</native:text>
                </native:row>
            @else
                <native:text class="text-xs text-theme-on-surface-variant">{{ $completed }} / {{ $total }} comprados</native:text>
            @endif
            <native:text class="text-xs font-semibold text-theme-on-surface-variant">{{ $percent }}%</native:text>
        </native:row>

        <native:column class="w-full h-2 rounded-full bg-theme-secondary">
            @if ($percent > 0)
                <native:column class="h-2 rounded-full bg-theme-primary w-[{{ $percent }}%]"></native:column>
            @endif
        </native:column>
    @endif
</native:column>
