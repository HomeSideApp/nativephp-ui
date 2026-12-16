<native:column class="w-full gap-2 rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
    <native:row class="w-full row items-center justify-between gap-2">
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
        @if ($statusLabel !== '')
            <native:row class="row items-center rounded-full bg-theme-secondary px-2 py-1">
                <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $statusLabel }}</native:text>
            </native:row>
        @endif
    </native:row>
    @if ($actions !== [])
        <native:row class="w-full row items-center gap-2">
            @foreach ($actions as $index => $action)
                <native:pressable @press="requestAction({{ $index }})" ref="inv-{{ $invitationId }}-{{ $action['id'] }}" class="rounded-md bg-theme-secondary px-2 py-1">
                    <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $action['label'] }}</native:text>
                </native:pressable>
            @endforeach
        </native:row>
    @endif
</native:column>
