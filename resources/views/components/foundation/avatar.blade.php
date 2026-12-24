@php
    $tone = $size === 'lg'
        ? 'bg-theme-primary'
        : 'border border-theme-outline-variant bg-theme-secondary';
    $text = match ($size) {
        'sm' => 'text-[11px] font-semibold',
        'lg' => 'text-base font-bold',
        default => 'text-xs font-semibold',
    };
    $textTone = match ($size) {
        'sm' => 'text-theme-on-surface-variant',
        'lg' => 'text-theme-on-primary',
        default => 'text-theme-on-surface',
    };
@endphp
<native:row class="row items-center gap-1">
    <native:column class="{{ $dimension }} items-center justify-center rounded-full overflow-hidden {{ $tone }}" a11y-label="{{ $a11yLabel }}">
        @if ($src !== '')
            <native:image :src="$src" alt="{{ $a11yLabel }}" fit="cover" class="w-full h-full rounded-full" />
        @else
            <native:text class="{{ $text }} {{ $textTone }}">{{ $fallback }}</native:text>
        @endif
    </native:column>
    @if ($counter !== '')
        <native:column class="{{ $dimension }} items-center justify-center rounded-full bg-theme-accent">
            <native:text class="{{ $text }} text-theme-on-accent">{{ $counter }}</native:text>
        </native:column>
    @endif
</native:row>
