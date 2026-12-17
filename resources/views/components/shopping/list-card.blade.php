<native:column class="w-full gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-4">
    @if ($coverSource !== '')
        <native:image :src="$coverSource" alt="{{ $title }}" fit="cover" class="w-full h-[120] rounded-md" />
    @endif

    <native:row class="w-full row items-start gap-3">
        @if ($coverSource === '')
            <native:column class="w-11 h-11 items-center justify-center rounded-lg bg-theme-secondary">
                <native:hs-icon name="{{ $iconName }}" size="20" tint="primary" />
            </native:column>
        @endif

        <native:column class="gap-1 flex-1">
            <native:text class="text-lg font-bold text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
            @if ($subtitle !== '')
                <native:text class="text-xs text-theme-on-surface-variant" :max-lines="2">{{ $subtitle }}</native:text>
            @endif
            @if ($pendingLabel !== '')
                <native:row class="row items-center self-start rounded-full bg-theme-warning px-2 py-1">
                    <native:text class="text-[11px] font-semibold text-theme-on-warning">{{ $pendingLabel }}</native:text>
                </native:row>
            @endif
        </native:column>

        @if ($scopeLabel !== '')
            <native:row class="row items-center gap-1 rounded-full border border-theme-outline-variant bg-theme-surface px-2 py-1">
                <native:hs-icon name="{{ $scopeIconName }}" size="12" tint="on-surface-variant" />
                <native:text class="text-[11px] font-semibold text-theme-on-surface">{{ $scopeLabel }}</native:text>
            </native:row>
        @endif
    </native:row>

    <native:row class="w-full row items-center gap-2">
        <native:pressable @press="requestOpen" ref="open-{{ $listId }}" class="flex-1 rounded-md bg-theme-primary px-4 py-3">
            <native:row class="row items-center justify-center gap-1">
                <native:text class="text-sm font-semibold text-theme-on-primary">{{ $openLabel }}</native:text>
                <native:hs-icon name="arrow-right" size="16" tint="on-primary" />
            </native:row>
        </native:pressable>

        <native:pressable @press="requestEdit" ref="edit-{{ $listId }}" class="rounded-md border border-theme-outline-variant bg-theme-surface p-3">
            <native:hs-icon name="pencil" size="16" tint="on-surface" label="{{ $editLabel }}" :decorative="false" />
        </native:pressable>

        <native:pressable @press="requestDelete" ref="delete-{{ $listId }}" class="rounded-md border border-theme-outline-variant bg-theme-surface p-3">
            <native:hs-icon name="trash-2" size="16" tint="destructive-text" label="{{ $deleteLabel }}" :decorative="false" />
        </native:pressable>
    </native:row>
</native:column>
