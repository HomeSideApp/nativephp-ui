@php
    $variant = $normalizedVariant;
    $shape = $normalizedShape;
    $interactive = ! $disabled && $label !== '';
    $bg = match ($variant) {
        'primary' => 'bg-theme-primary',
        'outline' => 'border border-theme-outline-variant bg-theme-surface',
        default => '',
    };
    $radius = $shape === 'circle' ? 'rounded-full' : 'rounded-md';
    $tint = $variant === 'primary' ? 'on-primary' : ($variant === 'outline' ? 'on-surface' : 'on-surface-variant');
    $classes = 'row items-center justify-center '.$radius.' p-2 '.$bg.($interactive ? '' : ' opacity-50');
@endphp
@if ($interactive)
    <native:pressable @press="requestPress" ref="{{ $label }}" class="{{ $classes }}">
        <native:hs-icon name="{{ $resolvedIconName }}" size="{{ $pixelSize }}" tint="{{ $tint }}" label="{{ $label }}" :decorative="false" />
    </native:pressable>
@else
    <native:column class="{{ $classes }}">
        <native:hs-icon name="{{ $resolvedIconName }}" size="{{ $pixelSize }}" tint="{{ $tint }}" />
    </native:column>
@endif
