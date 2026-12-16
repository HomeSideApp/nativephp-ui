<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    <native:column class="w-full gap-0">
        <native:row class="w-full row items-center gap-2">
            <native:pressable @press="requestToggle" ref="date-trigger" class="flex-1 rounded-md border border-theme-outline-variant bg-theme-background px-3 py-3">
                <native:row class="w-full row items-center justify-between gap-2">
                    <native:text class="text-sm {{ $display !== '' ? 'text-theme-on-surface' : 'text-theme-on-surface-variant' }}">{{ $display !== '' ? $display : $placeholder }}</native:text>
                    <native:hs-icon name="calendar" size="16" tint="on-surface-variant" />
                </native:row>
            </native:pressable>
            <native:pressable @press="requestToday" ref="date-quick-today" class="rounded-md bg-theme-secondary px-4 py-3">
                <native:row class="row items-center justify-center">
                    <native:text class="text-sm font-semibold text-theme-on-secondary">Hoy</native:text>
                </native:row>
            </native:pressable>
        </native:row>

        <native:popover :visible="$expanded" placement="bottom" @dismiss="dismiss" class="w-full">
            <native:column class="w-[320] gap-3 p-3">
                <native:row class="w-full row items-center justify-between gap-2">
                    <native:pressable @press="monthPrev" ref="date-prev" class="w-9 h-9 items-center justify-center rounded-md border border-theme-outline-variant bg-theme-background">
                        <native:hs-icon name="chevron-left" size="16" tint="on-surface" />
                    </native:pressable>
                    <native:pressable @press="toggleYm" ref="date-ym-toggle" class="rounded-md px-2 py-2">
                        <native:row class="row items-center gap-1">
                            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $monthLabel }}</native:text>
                            <native:hs-icon name="chevron-down" size="16" tint="on-surface-variant" />
                        </native:row>
                    </native:pressable>
                    <native:pressable @press="monthNext" ref="date-next" class="w-9 h-9 items-center justify-center rounded-md border border-theme-outline-variant bg-theme-background">
                        <native:hs-icon name="chevron-right" size="16" tint="on-surface" />
                    </native:pressable>
                </native:row>

                @if ($ymMode)
                    <native:row class="w-full row items-start gap-2">
                        <native:column class="flex-1 gap-1">
                            <native:text class="text-xs text-theme-on-surface-variant">Mes</native:text>
                            <native:scroll-view class="w-full h-[180] rounded-lg border border-theme-outline-variant bg-theme-background p-1">
                                <native:column class="w-full gap-1">
                                    @foreach ($monthOptions as $month)
                                        <native:pressable @press="pickMonth({{ $month['number'] }})" ref="ym-month-{{ $month['number'] }}" class="w-full rounded-md px-2 py-2 {{ $month['selected'] ? 'bg-theme-primary' : '' }}">
                                            <native:row class="row items-center justify-center">
                                                <native:text class="text-xs font-semibold {{ $month['selected'] ? 'text-theme-on-primary' : 'text-theme-on-surface' }}">{{ $month['label'] }}</native:text>
                                            </native:row>
                                        </native:pressable>
                                    @endforeach
                                </native:column>
                            </native:scroll-view>
                        </native:column>
                        <native:column class="flex-1 gap-1">
                            <native:text class="text-xs text-theme-on-surface-variant">Año</native:text>
                            <native:scroll-view class="w-full h-[180] rounded-lg border border-theme-outline-variant bg-theme-background p-1">
                                <native:column class="w-full gap-1">
                                    @foreach ($yearOptions as $year)
                                        <native:pressable @press="pickYear({{ $year['year'] }})" ref="ym-year-{{ $year['year'] }}" class="w-full rounded-md px-2 py-2 {{ $year['selected'] ? 'bg-theme-primary' : '' }}">
                                            <native:row class="row items-center justify-center">
                                                <native:text class="text-xs font-semibold {{ $year['selected'] ? 'text-theme-on-primary' : 'text-theme-on-surface' }}">{{ $year['year'] }}</native:text>
                                            </native:row>
                                        </native:pressable>
                                    @endforeach
                                </native:column>
                            </native:scroll-view>
                        </native:column>
                    </native:row>
                @else
                    <native:row class="w-full row items-center gap-1">
                        @foreach ($weekdays as $wd)
                            <native:column class="flex-1 items-center">
                                <native:text class="text-xs text-theme-on-surface-variant">{{ $wd }}</native:text>
                            </native:column>
                        @endforeach
                    </native:row>

                    @foreach ($weeks as $week)
                        <native:row class="w-full row items-center gap-1">
                            @foreach ($week as $cell)
                                @if ($cell === null)
                                    <native:column class="flex-1 h-9"></native:column>
                                @elseif ($cell['disabled'])
                                    <native:column class="flex-1 h-9 items-center justify-center rounded-md opacity-40">
                                        <native:row class="row items-center justify-center">
                                            <native:text class="text-sm text-theme-on-surface">{{ $cell['day'] }}</native:text>
                                        </native:row>
                                    </native:column>
                                @else
                                    <native:pressable @press="pick('{{ $cell['date'] }}')" ref="day-{{ $cell['date'] }}" class="flex-1 h-9 items-center justify-center rounded-md {{ $cell['selected'] ? 'bg-theme-primary' : ($cell['today'] ? 'bg-theme-secondary' : '') }}">
                                        <native:row class="row items-center justify-center">
                                            <native:text class="text-sm font-semibold {{ $cell['selected'] ? 'text-theme-on-primary' : ($cell['today'] ? 'text-theme-primary' : 'text-theme-on-surface') }}">{{ $cell['day'] }}</native:text>
                                        </native:row>
                                    </native:pressable>
                                @endif
                            @endforeach
                        </native:row>
                    @endforeach
                @endif

                <native:row class="w-full row items-center justify-between gap-2 border-t border-theme-outline-variant pt-2">
                    <native:row class="row items-center gap-1">
                        <native:pressable @press="requestToday" ref="foot-today" class="rounded-md bg-theme-secondary px-2 py-2">
                            <native:row class="row items-center justify-center">
                                <native:text class="text-xs font-semibold text-theme-on-secondary">Hoy</native:text>
                            </native:row>
                        </native:pressable>
                        <native:pressable @press="requestYesterday" ref="foot-yesterday" class="rounded-md bg-theme-secondary px-2 py-2">
                            <native:row class="row items-center justify-center">
                                <native:text class="text-xs font-semibold text-theme-on-secondary">Ayer</native:text>
                            </native:row>
                        </native:pressable>
                    </native:row>
                    <native:pressable @press="done" ref="foot-done" class="rounded-md bg-theme-primary px-3 py-2">
                        <native:row class="row items-center justify-center">
                            <native:text class="text-xs font-semibold text-theme-on-primary">{{ $doneLabel }}</native:text>
                        </native:row>
                    </native:pressable>
                </native:row>
            </native:column>
        </native:popover>
    </native:column>
</native:column>
