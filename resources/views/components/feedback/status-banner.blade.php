@php
    $map = [
        'info' => ['bg-theme-info', 'on-info', 'alert-circle'],
        'success' => ['bg-theme-success', 'on-success', 'check-circle-2'],
        'warning' => ['bg-theme-warning', 'on-warning', 'alert-triangle'],
        'error' => ['bg-theme-destructive', 'on-destructive', 'alert-circle'],
    ];
    [$bg, $tone, $icon] = $map[$tone];
@endphp
<native:row class="w-full row items-center gap-2 rounded-lg {{ $bg }} px-3 py-2">
    <native:hs-icon name="{{ $icon }}" size="16" tint="{{ $tone }}" />
    <native:text class="flex-1 text-sm font-semibold text-theme-{{ $tone }}">{{ $message ?? '' }}</native:text>
    @if ($actionLabel !== '')
        <native:pressable @press="requestAction" ref="{{ $actionLabel }}" class="rounded-md bg-theme-surface px-2 py-1">
            <native:text class="text-xs font-semibold text-theme-on-surface">{{ $actionLabel }}</native:text>
        </native:pressable>
    @endif
</native:row>
