@php
    $percent = (int) round($fraction * 100);
@endphp
<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-xs text-theme-on-surface-variant">{{ $label }}</native:text>
    @endif
    <native:column class="w-full h-2 rounded-full bg-theme-secondary">
        @if ($percent > 0)
            <native:column class="h-2 rounded-full bg-theme-primary w-[{{ $percent }}%]"></native:column>
        @endif
    </native:column>
</native:column>
