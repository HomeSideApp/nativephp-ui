@php
    $variant = $variant === 'primary' || $variant === 'secondary' || $variant === 'ghost' || $variant === 'destructive' ? $variant : 'primary';
    $size = $size === 'sm' ? 'sm' : 'md';
    $iconName = $resolvedIconName;
    $interactive = ! $disabled && ! $busy;
@endphp
@if ($iconName === '')
    <native:button
        variant="{{ $variant }}"
        size="{{ $size }}"
        :disabled="$disabled || $busy"
        @press="requestPress"
    >{{ $label }}</native:button>
@else
    @php
        $bg = match ($variant) {
            'primary' => 'bg-theme-primary text-theme-on-primary',
            'destructive' => 'bg-theme-destructive text-theme-on-destructive',
            'secondary' => 'bg-theme-secondary text-theme-on-secondary',
            default => 'bg-theme-background text-theme-primary',
        };
        $pad = $size === 'sm' ? 'px-3 py-2' : 'px-4 py-3';
        $tint = match ($variant) {
            'primary' => 'on-primary',
            'destructive' => 'on-destructive',
            'secondary' => 'on-secondary',
            default => 'primary',
        };
        $classes = 'row items-center justify-center gap-2 rounded-full '.$pad.' '.$bg.(! $interactive ? ' opacity-50' : '');
    @endphp
    <native:pressable @press="requestPress" class="{{ $classes }}">
        <native:row class="row items-center justify-center gap-2">
            <native:hs-icon name="{{ $iconName }}" size="20" tint="{{ $tint }}" />
            <native:text class="text-sm font-semibold">{{ $label }}</native:text>
        </native:row>
    </native:pressable>
@endif
