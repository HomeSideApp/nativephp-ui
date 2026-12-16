@php
    $variant = in_array($variant, ['filled', 'outlined'], true) ? $variant : 'filled';
    $border = $variant === 'outlined' ? 'border-theme-outline' : 'border-theme-outline-variant';
    $surfaceClasses = 'w-full gap-1 rounded-lg border '.$border.' bg-theme-surface p-4';
    if ($disabled) {
        $surfaceClasses .= ' opacity-50';
    }
    $interactive = $pressable && ! $disabled;
@endphp

<native:column class="{{ $surfaceClasses }}">
    @if ($interactive)
        <native:pressable @press="requestPress" class="w-full gap-1">
            <native:text class="text-base font-bold text-theme-on-surface">
                {{ $title }}
            </native:text>

            @if ($subtitle !== '')
                <native:text class="text-sm text-theme-on-surface-variant">
                    {{ $subtitle }}
                </native:text>
            @endif
        </native:pressable>
    @else
        <native:text class="text-base font-bold text-theme-on-surface">
            {{ $title }}
        </native:text>

        @if ($subtitle !== '')
            <native:text class="text-sm text-theme-on-surface-variant">
                {{ $subtitle }}
            </native:text>
        @endif
    @endif
</native:column>
