<native:column class="w-full column items-center gap-2 p-6">
    <native:hs-icon name="{{ $resolvedIconName }}" size="40" tint="on-surface-variant" />
    <native:text font="nunitosans-bold" class="text-xl text-theme-on-surface">{{ $title }}</native:text>
    @if ($body !== '')
        <native:text class="text-sm text-theme-on-surface-variant">{{ $body }}</native:text>
    @endif
    @if ($actionLabel !== '')
        <native:button variant="secondary" size="sm" @press="requestAction">{{ $actionLabel }}</native:button>
    @endif
</native:column>
