<native:row class="w-full row items-center gap-2{{ $bordered ? ' border-t border-theme-outline-variant pt-2' : '' }}">
    @if ($secondaryLabel !== '')
        @if ($disabled || $busy)
            <native:column class="flex-1 items-center justify-center rounded-md bg-theme-secondary px-4 py-3 opacity-50">
                <native:row class="row items-center justify-center"><native:text class="text-sm font-semibold text-theme-on-secondary">{{ $secondaryLabel }}</native:text></native:row>
            </native:column>
        @else
            <native:pressable @press="requestSecondary" ref="bottom-secondary" class="flex-1 rounded-md bg-theme-secondary px-4 py-3">
                <native:row class="row items-center justify-center"><native:text class="text-sm font-semibold text-theme-on-secondary">{{ $secondaryLabel }}</native:text></native:row>
            </native:pressable>
        @endif
    @endif
    @if ($disabled || $busy)
        <native:column class="flex-1 items-center justify-center rounded-md px-4 py-3 opacity-50 {{ $destructive ? 'bg-theme-destructive' : 'bg-theme-primary' }}">
            <native:row class="row items-center justify-center"><native:text class="text-sm font-semibold {{ $destructive ? 'text-theme-on-destructive' : 'text-theme-on-primary' }}">{{ $primaryLabel }}</native:text></native:row>
        </native:column>
    @else
        <native:pressable @press="requestPrimary" ref="bottom-primary" class="flex-1 rounded-md px-4 py-3 {{ $destructive ? 'bg-theme-destructive' : 'bg-theme-primary' }}">
            <native:row class="row items-center justify-center"><native:text class="text-sm font-semibold {{ $destructive ? 'text-theme-on-destructive' : 'text-theme-on-primary' }}">{{ $primaryLabel }}</native:text></native:row>
        </native:pressable>
    @endif
</native:row>
