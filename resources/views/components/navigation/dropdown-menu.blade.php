@if ($expanded)
    <native:column class="w-full gap-1 rounded-lg border border-theme-outline-variant bg-theme-surface p-1 shadow-lg">
        @foreach ($normalized as $index => $option)
            @php $selected = $option['id'] === $value; @endphp
            <native:pressable @press="choose({{ $index }})" ref="option-{{ $option['id'] }}" class="w-full rounded-md {{ $selected ? 'bg-theme-secondary' : '' }} px-3 py-2">
                <native:row class="w-full row items-center justify-between gap-2">
                    <native:row class="row items-center gap-2">
                        <native:hs-icon name="{{ $option['icon'] }}" size="16" tint="{{ $selected ? 'primary' : 'on-surface-variant' }}" />
                        <native:text class="text-sm {{ $selected ? 'font-semibold text-theme-primary' : 'text-theme-on-surface' }}">{{ $option['label'] }}</native:text>
                    </native:row>
                    @if ($selected)
                        <native:hs-icon name="check" size="16" tint="primary" />
                    @endif
                </native:row>
            </native:pressable>
        @endforeach

        @if ($actionLabel !== '')
            <native:column class="w-full h-[1] bg-theme-outline-variant"></native:column>
            <native:pressable @press="requestAction" ref="{{ $actionLabel }}" class="w-full rounded-md px-3 py-2">
                <native:row class="row items-center gap-2">
                    <native:hs-icon name="plus-circle" size="16" tint="primary" />
                    <native:text class="text-sm font-semibold text-theme-primary">{{ $actionLabel }}</native:text>
                </native:row>
            </native:pressable>
        @endif
    </native:column>
@endif
