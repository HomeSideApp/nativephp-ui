@php
    $variant = in_array($variant, ['filled', 'outlined'], true) ? $variant : 'filled';
    $border = $selected ? 'border-2 border-theme-primary' : ($variant === 'outlined' ? 'border border-theme-outline' : 'border border-theme-outline-variant');
    $surfaceClasses = 'w-full gap-3 rounded-lg '.$border.' bg-theme-surface p-4';
    if ($disabled) {
        $surfaceClasses .= ' opacity-50';
    }
    $interactive = $pressable && ! $disabled;
    $iconName = $resolvedIconName;
    $tone = in_array($badgeTone, ['neutral', 'accent', 'success', 'warning', 'info', 'destructive'], true) ? $badgeTone : 'accent';
    $badgeMap = [
        'neutral' => ['bg-theme-secondary', 'text-theme-on-secondary', 'bg-theme-primary'],
        'accent' => ['bg-theme-accent', 'text-theme-on-accent', 'bg-theme-primary'],
        'success' => ['bg-theme-success', 'text-theme-on-success', 'bg-theme-on-success'],
        'warning' => ['bg-theme-warning', 'text-theme-on-warning', 'bg-theme-on-warning'],
        'info' => ['bg-theme-info', 'text-theme-on-info', 'bg-theme-on-info'],
        'destructive' => ['bg-theme-destructive', 'text-theme-on-destructive', 'bg-theme-on-destructive'],
    ];
    [$badgeBg, $badgeText, $badgeDotColor] = $badgeMap[$tone];
@endphp

@if ($interactive)
    <native:pressable @press="requestPress" class="{{ $surfaceClasses }}">
        <native:column class="w-full gap-3">
            <native:row class="w-full row items-start justify-between gap-2">
                <native:row class="row items-center gap-2 flex-1">
                    @if ($iconName !== '')
                        <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                            <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
                        </native:column>
                    @endif
                    <native:column class="gap-1 flex-1">
                        <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                        @if ($subtitle !== '')
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                        @endif
                    </native:column>
                </native:row>
                @if ($badgeLabel !== '')
                    <native:row class="row items-center gap-1 rounded-full px-2 py-1 {{ $badgeBg }}">
                        @if ($badgeDot)
                            <native:column class="w-[8] h-[8] rounded-full {{ $badgeDotColor }}"></native:column>
                        @endif
                        <native:text class="text-xs font-semibold {{ $badgeText }}">{{ $badgeLabel }}</native:text>
                    </native:row>
                @endif
            </native:row>

            @if ($body !== '')
                <native:text class="text-sm text-theme-on-surface-variant">{{ $body }}</native:text>
            @endif

            @if ($footerStart !== '' || $footerEnd !== '')
                <native:row class="w-full row items-center justify-between gap-2 border-t border-theme-outline-variant pt-2">
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $footerStart }}</native:text>
                    <native:text class="text-sm font-semibold text-theme-on-surface">{{ $footerEnd }}</native:text>
                </native:row>
            @endif
        </native:column>
    </native:pressable>
@else
    <native:column class="{{ $surfaceClasses }}">
        <native:row class="w-full row items-start justify-between gap-2">
            <native:row class="row items-center gap-2 flex-1">
                @if ($iconName !== '')
                    <native:column class="w-9 h-9 items-center justify-center rounded-lg bg-theme-secondary">
                        <native:hs-icon name="{{ $iconName }}" size="16" tint="primary" />
                    </native:column>
                @endif
                <native:column class="gap-1 flex-1">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                    @if ($subtitle !== '')
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $subtitle }}</native:text>
                    @endif
                </native:column>
            </native:row>
            @if ($badgeLabel !== '')
                <native:row class="row items-center gap-1 rounded-full px-2 py-1 {{ $badgeBg }}">
                    @if ($badgeDot)
                        <native:column class="w-[8] h-[8] rounded-full {{ $badgeDotColor }}"></native:column>
                    @endif
                    <native:text class="text-xs font-semibold {{ $badgeText }}">{{ $badgeLabel }}</native:text>
                </native:row>
            @endif
        </native:row>

        @if ($body !== '')
            <native:text class="text-sm text-theme-on-surface-variant">{{ $body }}</native:text>
        @endif

        @if ($footerStart !== '' || $footerEnd !== '')
            <native:row class="w-full row items-center justify-between gap-2 border-t border-theme-outline-variant pt-2">
                <native:text class="text-xs text-theme-on-surface-variant">{{ $footerStart }}</native:text>
                <native:text class="text-sm font-semibold text-theme-on-surface">{{ $footerEnd }}</native:text>
            </native:row>
        @endif
    </native:column>
@endif
