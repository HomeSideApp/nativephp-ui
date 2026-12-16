<native:row class="w-full row items-center justify-between gap-2">
    <native:column class="gap-1 flex-1">
        <native:text font="nunitosans-bold" class="text-xl text-theme-on-surface">{{ $title }}</native:text>
        @if ($subtitle !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $subtitle }}</native:text>
        @endif
    </native:column>
    @if ($actionLabel !== '')
        <native:button variant="ghost" size="sm" @press="requestAction">{{ $actionLabel }}</native:button>
    @endif
</native:row>
