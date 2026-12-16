@php
    $interactive = ! $disabled && $label !== '';
    $classes = 'row items-center justify-center rounded-full p-2'.($interactive ? '' : ' opacity-50');
@endphp
@if ($interactive)
    <native:pressable @press="requestPress" ref="{{ $label }}" class="{{ $classes }}">
        <native:hs-icon name="{{ $resolvedIconName }}" size="{{ $pixelSize }}" tint="on-surface-variant" label="{{ $label }}" :decorative="false" />
    </native:pressable>
@else
    <native:column class="{{ $classes }}">
        <native:hs-icon name="{{ $resolvedIconName }}" size="{{ $pixelSize }}" tint="on-surface-variant" />
    </native:column>
@endif
