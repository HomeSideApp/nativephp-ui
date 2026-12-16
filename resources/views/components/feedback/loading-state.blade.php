@php
    $mode = $variant === 'skeleton' ? 'skeleton' : 'spinner';
@endphp
@if ($mode === 'skeleton')
    <native:column class="w-full gap-2 p-4">
        <native:column class="w-full h-[16] rounded-md bg-theme-surface-variant"></native:column>
        <native:column class="w-full h-[16] rounded-md bg-theme-surface-variant"></native:column>
        <native:column class="w-full h-[16] rounded-md bg-theme-surface-variant"></native:column>
        @if ($label !== '')
            <native:text class="text-xs text-theme-on-surface-variant">{{ $label }}</native:text>
        @endif
    </native:column>
@else
    <native:column class="w-full column items-center gap-2 p-6">
        <native:activity-indicator />
        @if ($label !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $label }}</native:text>
        @endif
    </native:column>
@endif
