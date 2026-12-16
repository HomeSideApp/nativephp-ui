<native:column class="w-full gap-2 rounded-lg border bg-theme-surface p-4 {{ $active ? 'border-2 border-theme-primary' : 'border-theme-outline-variant' }}">
    <native:pressable @press="requestOpen" ref="{{ $householdId }}" class="w-full">
        <native:column class="w-full gap-2">
            @if ($coverSource !== '')
                <native:image :src="$coverSource" alt="{{ $name }}" fit="cover" class="w-full h-24 rounded-md" />
            @endif
            <native:row class="w-full row items-center gap-2">
                <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                    <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
                </native:column>
                <native:column class="gap-1 flex-1">
                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $name }}</native:text>
                    @if ($memberCountLabel !== '')
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $memberCountLabel }}</native:text>
                    @endif
                </native:column>
                @if ($active)
                    <native:row class="row items-center gap-1 rounded-full bg-theme-accent px-2 py-1">
                        <native:column class="w-[8] h-[8] rounded-full bg-theme-primary"></native:column>
                        <native:text class="text-xs font-semibold text-theme-on-accent">Activo</native:text>
                    </native:row>
                @endif
            </native:row>
        </native:column>
    </native:pressable>
    <native:row class="w-full row items-center gap-2">
        @if (! $active)
            <native:pressable @press="requestSelect" ref="select-{{ $householdId }}" class="flex-1 rounded-md bg-theme-secondary px-3 py-2">
                <native:row class="row items-center justify-center"><native:text class="text-xs font-semibold text-theme-on-secondary">Seleccionar</native:text></native:row>
            </native:pressable>
        @endif
        <native:pressable @press="requestInvite" ref="invite-{{ $householdId }}" class="flex-1 rounded-md bg-theme-secondary px-3 py-2">
            <native:row class="row items-center justify-center"><native:text class="text-xs font-semibold text-theme-on-secondary">Invitar</native:text></native:row>
        </native:pressable>
    </native:row>
</native:column>
