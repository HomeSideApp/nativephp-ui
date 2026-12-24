<native:bottom-sheet :visible="$visible" @dismiss="dismiss" detents="fit">
    <native:column class="w-full gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-4 shadow-lg">
        <native:row class="w-full row items-start gap-3">
            <native:column class="w-9 h-9 items-center justify-center rounded-full {{ $destructive ? 'bg-theme-destructive' : 'bg-theme-secondary' }}">
                <native:hs-icon name="{{ $destructive ? 'alert-triangle' : 'alert-circle' }}" size="16" tint="{{ $destructive ? 'on-destructive' : 'on-secondary' }}" />
            </native:column>
            <native:column class="gap-1 flex-1">
                <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                @if ($message !== '')
                    <native:text class="text-sm text-theme-on-surface-variant">{{ $message }}</native:text>
                @endif
            </native:column>
        </native:row>

        <native:row class="w-full row items-center gap-2">
            <native:pressable @press="dismiss" ref="{{ $cancelLabel }}" class="flex-1 rounded-md bg-theme-secondary px-4 py-2">
                <native:row class="row items-center justify-center">
                    <native:text class="text-sm font-semibold text-theme-on-secondary">{{ $cancelLabel }}</native:text>
                </native:row>
            </native:pressable>
            <native:pressable @press="confirm" ref="{{ $confirmLabel }}" class="flex-1 rounded-md px-4 py-2 {{ $destructive ? 'bg-theme-destructive' : 'bg-theme-primary' }}">
                <native:row class="row items-center justify-center">
                    <native:text class="text-sm font-semibold {{ $destructive ? 'text-theme-on-destructive' : 'text-theme-on-primary' }}">{{ $confirmLabel }}</native:text>
                </native:row>
            </native:pressable>
        </native:row>
    </native:column>
</native:bottom-sheet>
