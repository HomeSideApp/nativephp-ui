@php
    $tone = in_array($tone, ['neutral', 'accent', 'success', 'warning', 'info', 'destructive'], true) ? $tone : 'neutral';
    $map = [
        'neutral' => ['bg-theme-secondary', 'text-theme-on-secondary', 'on-secondary', 'bg-theme-primary'],
        'accent' => ['bg-theme-accent', 'text-theme-on-accent', 'on-accent', 'bg-theme-primary'],
        'success' => ['bg-theme-success', 'text-theme-on-success', 'on-success', 'bg-theme-on-success'],
        'warning' => ['bg-theme-warning', 'text-theme-on-warning', 'on-warning', 'bg-theme-on-warning'],
        'info' => ['bg-theme-info', 'text-theme-on-info', 'on-info', 'bg-theme-on-info'],
        'destructive' => ['bg-theme-destructive', 'text-theme-on-destructive', 'on-destructive', 'bg-theme-on-destructive'],
    ];
    [$bg, $text, $tint, $dotColor] = $map[$tone];
    $iconName = $resolvedIconName;
@endphp
<native:row class="row items-center gap-1 rounded-full px-2 py-1 {{ $bg }}">
    @if ($dot)
        <native:column class="w-[8] h-[8] rounded-full {{ $dotColor }}"></native:column>
    @endif
    @if ($iconName !== '')
        <native:hs-icon name="{{ $iconName }}" size="12" tint="{{ $tint }}" />
    @endif
    <native:text class="text-xs font-semibold {{ $text }}">{{ $label }}</native:text>
</native:row>
