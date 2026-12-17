{{-- Compact product shortcut (recents / catalogue): neutral chip with fixed
     height and centered content (design "Usados recientemente"). --}}
@if ($disabled)
    <native:column class="w-full h-[76] gap-1 rounded-md border border-theme-outline-variant bg-theme-secondary p-2 opacity-50">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-5 h-5" />
            @elseif ($resolvedIconName !== '')
                <native:column class="w-5 h-5 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface-variant" />
                </native:column>
            @else
                <native:column class="w-5 h-5 items-center justify-center">
                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-xs text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
        </native:column>
    </native:column>
@else
    <native:pressable @press="requestAdd" ref="{{ $productId }}" class="w-full h-[76] rounded-md border border-theme-outline-variant bg-theme-secondary p-2">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-5 h-5" />
            @elseif ($resolvedIconName !== '')
                <native:column class="w-5 h-5 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface-variant" />
                </native:column>
            @else
                <native:column class="w-5 h-5 items-center justify-center">
                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-xs text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
        </native:column>
    </native:pressable>
@endif
