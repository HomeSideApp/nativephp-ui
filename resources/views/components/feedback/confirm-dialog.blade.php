<native:hs-dialog :visible="$visible" :dismissible="true" @dismiss="dismiss">
    <native:column class="w-full gap-3 p-5">
        <native:row class="w-full row items-start gap-3">
            <native:column class="w-9 h-9 items-center justify-center rounded-full bg-theme-secondary">
                <native:hs-icon name="{{ $destructive ? 'alert-triangle' : 'alert-circle' }}" size="16" tint="{{ $destructive ? 'destructive-text' : 'on-surface-variant' }}" />
            </native:column>
            <native:text class="flex-1 text-lg font-bold text-theme-on-surface">{{ $title }}</native:text>
        </native:row>

        @if ($message !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $message }}</native:text>
        @endif

        <native:row class="w-full row items-center justify-end gap-2 border-t border-theme-outline-variant pt-3">
            <native:pressable @press="dismiss" ref="{{ $cancelLabel }}" class="rounded-md border border-theme-outline-variant bg-theme-surface px-4 py-2">
                <native:row class="row items-center justify-center">
                    <native:text class="text-sm font-semibold text-theme-on-surface">{{ $cancelLabel }}</native:text>
                </native:row>
            </native:pressable>
            <native:pressable @press="confirm" ref="{{ $confirmLabel }}" class="rounded-md px-4 py-2 {{ $destructive ? 'bg-theme-destructive' : 'bg-theme-primary' }}">
                <native:row class="row items-center justify-center">
                    <native:text class="text-sm font-semibold {{ $destructive ? 'text-theme-on-destructive' : 'text-theme-on-primary' }}">{{ $confirmLabel }}</native:text>
                </native:row>
            </native:pressable>
        </native:row>
    </native:column>
</native:hs-dialog>
