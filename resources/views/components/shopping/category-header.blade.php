<native:pressable @press="requestToggle" ref="{{ $categoryId }}" class="w-full rounded-md px-1 py-2">
    <native:row class="w-full row items-center justify-between gap-2">
        <native:row class="row items-center gap-2 flex-1">
            @if ($tintHex !== null)
                <native:column class="w-[10] h-[10] rounded-full bg-[{{ $tintHex }}]"></native:column>
            @endif
            <native:text class="text-base font-bold text-theme-on-surface">{{ $title }}</native:text>
            @if ($count > 0)
                <native:text class="text-xs text-theme-on-surface-variant">{{ $count }}</native:text>
            @endif
        </native:row>
        <native:hs-icon name="{{ $chevron }}" size="16" tint="on-surface-variant" />
    </native:row>
</native:pressable>
