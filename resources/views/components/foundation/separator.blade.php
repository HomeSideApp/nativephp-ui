@php
    $color = $tone === 'strong' ? 'bg-theme-outline' : 'bg-theme-outline-variant';
    $wrapper = 'w-full gap-0'.($inset ? ' px-4' : '');
@endphp
<native:column class="{{ $wrapper }}">
    <native:divider class="{{ $color }}" />
</native:column>
