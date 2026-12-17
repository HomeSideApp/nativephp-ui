{{-- Fixed height and centered content so a row of three chips is always even. --}}
@if ($disabled)
    <native:column class="w-full h-[88] gap-1 rounded-lg border bg-[{{ $tint['light'] }}] dark:bg-[{{ $tint['dark'] }}] border-[{{ $tint['borderLight'] }}] dark:border-[{{ $tint['borderDark'] }}] p-2 opacity-50">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-6 h-6" />
            @elseif ($resolvedIconName !== '')
                <native:column class="w-6 h-6 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface" />
                </native:column>
            @else
                <native:column class="w-6 h-6 items-center justify-center">
                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-xs font-semibold text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
        </native:column>
    </native:column>
@else
    <native:pressable @press="requestAdd" ref="{{ $productId }}" class="w-full h-[88] rounded-lg border bg-[{{ $tint['light'] }}] dark:bg-[{{ $tint['dark'] }}] border-[{{ $tint['borderLight'] }}] dark:border-[{{ $tint['borderDark'] }}] p-2">
        <native:column class="w-full h-full items-center justify-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-6 h-6" />
            @elseif ($resolvedIconName !== '')
                <native:column class="w-6 h-6 items-center justify-center">
                    <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface" />
                </native:column>
            @else
                <native:column class="w-6 h-6 items-center justify-center">
                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $initial }}</native:text>
                </native:column>
            @endif
            <native:text class="text-center text-xs font-semibold text-theme-on-surface" :max-lines="2">{{ $title }}</native:text>
        </native:column>
    </native:pressable>
@endif
