@php
    $variant = in_array($variant, ['filled', 'outlined'], true) ? $variant : 'filled';
    $border = $selected ? 'border-2 border-theme-primary' : ($variant === 'outlined' ? 'border border-theme-outline' : 'border border-theme-outline-variant');
    $surfaceClasses = 'w-full gap-2 rounded-lg '.$border.' bg-theme-surface p-4';
    if ($disabled) {
        $surfaceClasses .= ' opacity-50';
    }
    $interactive = $pressable && ! $disabled;
    $iconName = $resolvedIconName;
@endphp

@if ($interactive)
    <native:pressable @press="requestPress" class="{{ $surfaceClasses }}">
        <native:column class="w-full gap-2">
            @if ($iconName !== '')
                <native:row class="w-full row items-center gap-2">
                    <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                        <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
                    </native:column>
                    <native:column class="gap-1 flex-1">
                        <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                        @if ($subtitle !== '')
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                        @endif
                    </native:column>
                </native:row>
            @else
                <native:text class="text-base font-bold text-theme-on-surface">{{ $title }}</native:text>
                @if ($subtitle !== '')
                    <native:text class="text-sm text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                @endif
            @endif
        </native:column>
    </native:pressable>
@else
    <native:column class="{{ $surfaceClasses }}">
        @if ($iconName !== '')
                <native:row class="w-full row items-center gap-2">
                    <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                        <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
                    </native:column>
                    <native:column class="gap-1 flex-1">
                        <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                        @if ($subtitle !== '')
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                        @endif
                    </native:column>
                </native:row>
            @else
                <native:text class="text-base font-bold text-theme-on-surface">{{ $title }}</native:text>
                @if ($subtitle !== '')
                    <native:text class="text-sm text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                @endif
            @endif
    </native:column>
@endif
