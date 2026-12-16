<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-xs text-theme-on-surface-variant">{{ $label }}</native:text>
    @endif
    <native:progress-bar :value="$fraction" class="w-full" />
</native:column>
