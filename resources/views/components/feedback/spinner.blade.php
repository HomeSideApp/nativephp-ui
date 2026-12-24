<native:row class="row items-center gap-2">
    <native:activity-indicator />
    @if ($label !== '')
        <native:text class="{{ $size === 'sm' ? 'text-xs' : 'text-sm' }} {{ $tone === 'primary' ? 'text-theme-primary' : 'text-theme-on-surface' }}">{{ $label }}</native:text>
    @endif
</native:row>
