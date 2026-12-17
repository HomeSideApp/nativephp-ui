@php
    $stateTint = $failed ? 'destructive-text' : ($checked ? 'primary' : 'on-surface-variant');
@endphp
{{-- Fixed height and centered content: every tile in the grid has the same
     size no matter the icon/image, title length or extra indicators. --}}
@if ($disabled)
    <native:column class="flex-1 h-[108] gap-1 rounded-lg p-3 opacity-50 {{ $tintClass }}">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($resolvedIconName !== '')
                <native:column class="w-10 h-10 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
                </native:column>
            @else
                <native:column class="w-10 h-10 items-center justify-center">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-sm font-semibold text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
            @if ($quantityLabel !== '')
                <native:text class="text-center text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
            @endif
        </native:column>
    </native:column>
@else
    <native:pressable @press="requestToggle" @longPress="requestEdit" ref="{{ $itemId }}" class="flex-1 h-[108] rounded-lg p-3 {{ $tintClass }}">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image src="{{ $imageSource }}" alt="{{ $title }}" fit="cover" class="w-10 h-10 rounded-md" />
            @elseif ($resolvedIconName !== '')
                <native:column class="w-10 h-10 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="20" tint="on-surface" />
                </native:column>
            @else
                <native:column class="w-10 h-10 items-center justify-center">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-sm font-semibold text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
            @if ($quantityLabel !== '')
                <native:text class="text-center text-xs text-theme-on-surface-variant">{{ $quantityLabel }}</native:text>
            @endif
            @if ($indicator !== '')
                <native:hs-icon name="{{ $indicator }}" size="12" tint="{{ $stateTint }}" />
            @endif
        </native:column>
    </native:pressable>
@endif
