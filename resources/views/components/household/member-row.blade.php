<native:row class="w-full row items-center gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
    @if ($avatarSource !== '')
        <native:image :src="$avatarSource" alt="{{ $displayName }}" fit="cover" class="w-8 h-8 rounded-full" />
    @else
        <native:column class="w-8 h-8 items-center justify-center rounded-full bg-theme-secondary">
            <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $initials }}</native:text>
        </native:column>
    @endif
    <native:column class="gap-1 flex-1">
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $displayName }}</native:text>
        @if ($roleLabel !== '')
            <native:text class="text-xs text-theme-on-surface-variant">{{ $roleLabel }}</native:text>
        @endif
    </native:column>
    @if ($canManage)
        <native:pressable @press="requestManage" ref="manage-{{ $memberId }}" class="rounded-md p-1">
            <native:row class="row items-center justify-center">
                <native:hs-icon name="sliders-horizontal" size="16" tint="on-surface-variant" label="Gestionar miembro" :decorative="false" />
            </native:row>
        </native:pressable>
    @endif
</native:row>
