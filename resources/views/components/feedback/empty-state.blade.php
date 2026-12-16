<native:column class="w-full gap-2 rounded-lg border border-dashed border-theme-outline bg-theme-surface p-5">
    <native:column class="w-full column items-center gap-2">
        <native:column class="w-11 h-11 items-center justify-center rounded-full bg-theme-secondary">
            <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="primary" />
        </native:column>
        <native:text font="nunitosans-bold" class="text-xl text-theme-on-surface">{{ $title }}</native:text>
        @if ($body !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $body }}</native:text>
        @endif
        @if ($actionLabel !== '')
            <native:pressable @press="requestAction" class="row items-center justify-center gap-2 rounded-md bg-theme-primary px-4 py-2">
                <native:row class="row items-center justify-center gap-2">
                    <native:hs-icon name="plus" size="16" tint="on-primary" />
                    <native:text class="text-sm font-semibold text-theme-on-primary">{{ $actionLabel }}</native:text>
                </native:row>
            </native:pressable>
        @endif
    </native:column>
</native:column>
