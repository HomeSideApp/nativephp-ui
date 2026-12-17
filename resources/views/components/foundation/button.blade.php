@php
    $variant = in_array($normalizedVariant, ['primary', 'secondary', 'ghost', 'destructive', 'destructive-outline', 'outline'], true) ? $normalizedVariant : 'primary';
    $size = $normalizedSize === 'sm' ? 'sm' : 'md';
    $iconName = $resolvedIconName;
    $interactive = ! $disabled && ! $busy;
@endphp
@if ($iconName === '' && $variant !== 'outline')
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
            'destructive-outline' => 'border border-theme-destructive bg-theme-surface text-theme-destructive-text',
            'secondary' => 'bg-theme-secondary text-theme-on-secondary',
            'outline' => 'border border-theme-outline bg-theme-surface text-theme-on-surface',
            default => 'bg-theme-background text-theme-primary',
        };
        $pad = $size === 'sm' ? 'px-3 py-2' : 'px-4 py-3';
        $tint = match ($variant) {
            'primary' => 'on-primary',
            'destructive' => 'on-destructive',
            'destructive-outline' => 'destructive-text',
            'secondary' => 'on-secondary',
            'outline' => 'on-surface',
            default => 'primary',
        };
        $textTone = match ($variant) {
            'primary' => 'text-theme-on-primary',
            'destructive' => 'text-theme-on-destructive',
            'destructive-outline' => 'text-theme-destructive-text',
            'secondary' => 'text-theme-on-secondary',
            'outline' => 'text-theme-on-surface',
            default => 'text-theme-primary',
        };
        $classes = 'row items-center justify-center gap-2 rounded-md '.$pad.' '.$bg.(! $interactive ? ' opacity-50' : '');
    @endphp
    <native:pressable @press="requestPress" class="{{ $classes }}">
        <native:row class="row items-center justify-center gap-2">
            @if ($iconName !== '')
                <native:hs-icon name="{{ $iconName }}" size="16" tint="{{ $tint }}" />
            @endif
            <native:text class="text-sm font-semibold {{ $textTone }}">{{ $label }}</native:text>
        </native:row>
    </native:pressable>
@endif
