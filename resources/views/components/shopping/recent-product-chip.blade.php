@if ($disabled)
    <native:column class="w-full gap-1 rounded-lg border bg-[{{ $tint['light'] }}] dark:bg-[{{ $tint['dark'] }}] border-[{{ $tint['borderLight'] }}] dark:border-[{{ $tint['borderDark'] }}] p-2 opacity-50">
        <native:column class="w-full items-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-6 h-6" />
            @else
                <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface" />
            @endif
            <native:text class="text-xs font-semibold text-theme-on-surface">{{ $title }}</native:text>
        </native:column>
    </native:column>
@else
    <native:pressable @press="requestAdd" ref="{{ $productId }}" class="w-full rounded-lg border bg-[{{ $tint['light'] }}] dark:bg-[{{ $tint['dark'] }}] border-[{{ $tint['borderLight'] }}] dark:border-[{{ $tint['borderDark'] }}] p-2">
        <native:column class="w-full items-center gap-1">
            @if ($imageSource !== '')
                <native:image :src="$imageSource" alt="{{ $title }}" fit="contain" class="w-6 h-6" />
            @else
                <native:hs-icon name="{{ $resolvedIconName }}" size="16" tint="on-surface" />
            @endif
            <native:text class="text-xs font-semibold text-theme-on-surface">{{ $title }}</native:text>
        </native:column>
    </native:pressable>
@endif
