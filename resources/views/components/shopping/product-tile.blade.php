@php
    $stateTint = $failed ? 'destructive-text' : ($checked ? 'primary' : 'on-surface-variant');
@endphp
@if ($disabled)
    <native:column class="flex-1 gap-1 rounded-lg p-3 opacity-50 {{ $tintClass }}">
        <native:column class="w-full items-center justify-center gap-1">
            <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($quantityLabel !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
            @endif
        </native:column>
    </native:column>
@else
    <native:pressable @press="requestToggle" @longPress="requestEdit" ref="{{ $itemId }}" class="flex-1 rounded-lg p-3 {{ $tintClass }}">
        <native:column class="w-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image src="{{ $imageSource }}" alt="{{ $title }}" fit="cover" class="w-10 h-10 rounded-md" />
            @else
                <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
            @endif
            <native:text class="text-sm font-semibold text-theme-on-surface">{{ $title }}</native:text>
            @if ($quantityLabel !== '')
                <native:text class="text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
            @endif
            @if ($indicator !== '')
                <native:hs-icon name="{{ $indicator }}" size="12" tint="{{ $stateTint }}" />
            @endif
        </native:column>
    </native:pressable>
@endif
