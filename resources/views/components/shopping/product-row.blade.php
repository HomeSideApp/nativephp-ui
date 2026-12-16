@php
    $stateTint = $failed ? 'destructive-text' : ($checked ? 'primary' : 'on-surface-variant');
@endphp
@if ($disabled)
    <native:row class="w-full row items-center gap-3 rounded-lg p-3 opacity-50 {{ $tintClass }}">
        <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
        <native:column class="gap-1 flex-1">
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($quantityLabel !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
            @endif
        </native:column>
    </native:row>
@else
    <native:pressable @press="requestToggle" @longPress="requestEdit" ref="{{ $itemId }}" class="w-full rounded-lg p-3 {{ $tintClass }}">
        <native:row class="w-full row items-center gap-3">
            @if ($imageSource !== '')
                <native:image src="{{ $imageSource }}" alt="{{ $title }}" fit="cover" class="w-10 h-10 rounded-md" />
            @else
                <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
            @endif
            <native:column class="gap-1 flex-1">
                <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
                @if ($quantityLabel !== '')
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
                @endif
            </native:column>
            @if ($indicator !== '')
                <native:hs-icon name="{{ $indicator }}" size="16" tint="{{ $stateTint }}" />
            @endif
        </native:row>
    </native:pressable>
@endif
