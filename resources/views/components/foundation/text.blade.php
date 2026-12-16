@php
    $variant = in_array($variant, ['display', 'headline', 'title', 'body', 'label', 'caption', 'code'], true) ? $variant : 'body';
    $tone = in_array($tone, ['on-surface', 'on-surface-variant', 'on-background', 'primary', 'destructive-text'], true) ? $tone : 'on-surface';
    $class = match ($variant) {
        'display' => 'text-[32] font-extrabold',
        'headline' => 'text-[28] font-bold',
        'title' => 'text-xl font-bold',
        'body' => 'text-base',
        'label' => 'text-sm font-semibold',
        'caption' => 'text-xs',
        'code' => 'text-[13]',
    };
    $font = match ($variant) {
        'display' => 'nunitosans-extrabold',
        'headline', 'title' => 'nunitosans-bold',
        'code' => 'jetbrainsmono',
        'label' => 'inter-semibold',
        default => 'inter',
    };
    $lines = $maxLines > 0 ? ' :max-lines="'.$maxLines.'"' : '';
@endphp
<native:text font="{{ $font }}" class="{{ $class }} text-theme-{{ $tone }}"{!! $lines !!}>{{ $text }}</native:text>
