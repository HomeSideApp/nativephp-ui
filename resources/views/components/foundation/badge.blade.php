@php
    $tone = in_array($tone, ['neutral', 'accent', 'success', 'warning', 'info', 'destructive'], true) ? $tone : 'neutral';
    $map = [
        'neutral' => ['bg-theme-surface-variant', 'text-theme-on-surface-variant', 'on-surface-variant'],
        'accent' => ['bg-theme-accent', 'text-theme-on-accent', 'on-accent'],
        'success' => ['bg-theme-success', 'text-theme-on-success', 'on-success'],
        'warning' => ['bg-theme-warning', 'text-theme-on-warning', 'on-warning'],
        'info' => ['bg-theme-info', 'text-theme-on-info', 'on-info'],
        'destructive' => ['bg-theme-destructive', 'text-theme-on-destructive', 'on-destructive'],
    ];
    [$bg, $text, $tint] = $map[$tone];
    $iconName = $resolvedIconName;
@endphp
<native:row class="row items-center gap-1 rounded-full px-2 py-1 {{ $bg }}">
    @if ($iconName !== '')
        <native:hs-icon name="{{ $iconName }}" size="16" tint="{{ $tint }}" />
    @endif
    <native:text class="text-xs font-semibold {{ $text }}">{{ $label }}</native:text>
</native:row>
