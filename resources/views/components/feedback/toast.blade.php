@php
    $tone = $normalizedTone;
    $map = [
        'success' => ['bg-theme-accent', 'on-accent', 'check-circle-2', 'border-theme-outline-variant', 'primary'],
        'deleted' => ['bg-theme-secondary', 'on-secondary', 'trash-2', 'border-theme-outline-variant', 'primary'],
        'warning' => ['bg-theme-warning', 'on-warning', 'alert-triangle', 'border-theme-warning', 'on-warning'],
        'error' => ['bg-theme-destructive', 'on-destructive', 'alert-circle', 'border-theme-destructive', 'destructive-text'],
        'info' => ['bg-theme-info', 'on-info', 'bell', 'border-theme-outline-variant', 'primary'],
    ];
    [$badgeBg, $badgeTint, $icon, $border, $actionTint] = $map[$tone];
@endphp
<native:row class="w-full row items-center gap-3 rounded-lg border {{ $border }} bg-theme-surface p-3 shadow-md">
    <native:column class="w-8 h-8 items-center justify-center rounded-full {{ $badgeBg }}">
        <native:hs-icon name="{{ $icon }}" size="16" tint="{{ $badgeTint }}" />
    </native:column>

    <native:column class="gap-1 flex-1">
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
        @if ($description !== '')
            <native:text class="text-xs text-theme-on-surface-variant">{{ $description }}</native:text>
        @endif
    </native:column>

    @if ($actionLabel !== '')
        <native:pressable @press="requestAction" ref="{{ $actionLabel }}" class="rounded-md bg-theme-secondary px-2 py-2">
            <native:text class="text-sm font-semibold text-theme-{{ $actionTint }}">{{ $actionLabel }}</native:text>
        </native:pressable>
    @endif

    @if ($dismissible)
        <native:pressable @press="requestDismiss" ref="dismiss" class="w-7 h-7 items-center justify-center rounded-md">
            <native:hs-icon name="x" size="16" tint="on-surface-variant" label="Cerrar notificación" :decorative="false" />
        </native:pressable>
    @endif
</native:row>
