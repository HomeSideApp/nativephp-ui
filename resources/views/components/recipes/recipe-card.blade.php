@php
    $tone = in_array($badgeTone, ['neutral', 'accent', 'success', 'warning', 'info', 'destructive'], true) ? $badgeTone : 'accent';
    $badgeMap = [
        'neutral' => ['bg-theme-secondary', 'text-theme-on-secondary'],
        'accent' => ['bg-theme-accent', 'text-theme-on-accent'],
        'success' => ['bg-theme-success', 'text-theme-on-success'],
        'warning' => ['bg-theme-warning', 'text-theme-on-warning'],
        'info' => ['bg-theme-info', 'text-theme-on-info'],
        'destructive' => ['bg-theme-destructive', 'text-theme-on-destructive'],
    ];
    [$badgeBg, $badgeText] = $badgeMap[$tone];
@endphp
<native:pressable @press="requestOpen" ref="{{ $recipeId }}" class="w-full rounded-lg border border-theme-outline-variant bg-theme-surface">
    <native:column class="w-full gap-0">
        @if ($imageSource !== '')
            <native:image src="{{ $imageSource }}" alt="{{ $imageAlt }}" fit="cover" class="w-full h-40" />
        @else
            <native:column class="w-full h-40 items-center justify-center bg-theme-secondary">
                <native:hs-icon name="image" size="40" tint="on-surface-variant" />
            </native:column>
        @endif

        <native:column class="w-full gap-2 p-4">
            <native:row class="w-full row items-start justify-between gap-2">
                <native:column class="flex-1">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $title }}</native:text>
                </native:column>
                @if ($badgeLabel !== '')
                    <native:row class="row items-center rounded-full px-2 py-1 {{ $badgeBg }}">
                        <native:text class="text-xs font-semibold {{ $badgeText }}">{{ $badgeLabel }}</native:text>
                    </native:row>
                @endif
            </native:row>

            @if ($body !== '')
                <native:text class="text-sm text-theme-on-surface-variant">{{ $body }}</native:text>
            @endif

            @if ($statusLabel !== '')
                <native:row class="row items-center gap-1.5">
                    <native:hs-icon name="{{ $statusIcon !== '' ? $statusIcon : 'lock' }}" size="14" tint="on-surface-variant" />
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $statusLabel }}</native:text>
                </native:row>
            @endif

            @if ($normalizedMeta !== [])
                <native:row class="w-full row items-center gap-4 border-t border-theme-outline-variant pt-2">
                    @foreach ($normalizedMeta as $item)
                        <native:row class="row items-center gap-1">
                            <native:hs-icon name="{{ $item['icon'] }}" size="16" tint="on-surface-variant" />
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $item['label'] }}</native:text>
                        </native:row>
                    @endforeach
                </native:row>
            @endif
        </native:column>
    </native:column>
</native:pressable>
