@php
    $triggerShape = $expanded
        ? 'rounded-t-lg border border-theme-outline-variant'
        : 'rounded-md border border-theme-outline-variant';
@endphp
<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif

    <native:column class="w-full gap-0">
        <native:pressable @press="requestToggle" ref="{{ $label }}" class="w-full {{ $triggerShape }} bg-theme-background px-3 py-2">
            <native:row class="w-full row items-center justify-between gap-2">
                @if (count($chips) === 0)
                    <native:text class="text-sm text-theme-on-surface-variant">{{ $placeholder }}</native:text>
                @else
                    <native:row class="row flex-wrap items-center gap-1 flex-1">
                        @foreach ($chips as $chip)
                            <native:pressable @press="choose('{{ $chip['id'] }}')" ref="chip-{{ $chip['id'] }}" class="row items-center gap-1 rounded-md bg-theme-secondary px-2 py-1">
                                <native:text class="text-xs text-theme-on-secondary">{{ $chip['label'] }}</native:text>
                                <native:hs-icon name="x" size="12" tint="on-secondary" />
                            </native:pressable>
                        @endforeach
                    </native:row>
                @endif
                <native:hs-icon name="chevron-down" size="16" tint="on-surface-variant" />
            </native:row>
        </native:pressable>

        @if ($expanded)
            <native:hs-overlay-panel :visible="$expanded" :corner-top="0" :corner-bottom="12" @dismiss="dismiss">
                <native:column class="w-full gap-0">
                    <native:column class="w-full gap-0 border-b border-theme-outline-variant p-2">
                        <native:row class="w-full row items-center gap-2 rounded-md border border-theme-outline-variant bg-theme-background px-2">
                            <native:hs-icon name="search" size="14" tint="on-surface-variant" />
                            <native:bare-text-input
                                class="flex-1"
                                value="{{ $search }}"
                                placeholder="{{ $searchPlaceholder }}"
                                @change="handleSearch"
                            />
                        </native:row>
                    </native:column>

                    @if (count($filtered) === 0)
                        <native:text class="w-full p-3 text-center text-sm text-theme-on-surface-variant">{{ $emptyLabel }}</native:text>
                    @else
                        <native:column class="w-full gap-0 py-1">
                            @foreach ($filtered as $option)
                                <native:pressable @press="choose('{{ $option['id'] }}')" ref="option-{{ $option['id'] }}" class="w-full px-3 py-2 {{ $option['selected'] ? 'bg-theme-secondary' : '' }}">
                                    <native:row class="w-full row items-center justify-between gap-2">
                                        <native:text class="text-sm {{ $option['selected'] ? 'font-semibold text-theme-primary' : 'text-theme-on-surface' }}">{{ $option['label'] }}</native:text>
                                        @if ($option['selected'])
                                            <native:hs-icon name="check" size="16" tint="primary" />
                                        @endif
                                    </native:row>
                                </native:pressable>
                            @endforeach
                        </native:column>
                    @endif

                    <native:row class="w-full row items-center justify-between gap-2 border-t border-theme-outline-variant px-3 py-2">
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $summary }}</native:text>
                        <native:pressable @press="clear" ref="multiselect-clear" class="p-1">
                            <native:text class="text-sm font-semibold text-theme-primary">{{ $clearLabel }}</native:text>
                        </native:pressable>
                    </native:row>
                </native:column>
            </native:hs-overlay-panel>
        @endif
    </native:column>

    @if ($error !== '')
        <native:text class="text-xs text-theme-destructive-text">{{ $error }}</native:text>
    @endif
</native:column>
