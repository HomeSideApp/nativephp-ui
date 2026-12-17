<native:column class="w-full gap-2">
    @foreach ($rows as $row)
        <native:row class="w-full row items-center gap-2">
            @foreach ($row as $icon)
                <native:pressable @press="select({{ $icon['index'] }})" ref="icon-{{ $icon['name'] }}" class="flex-1 h-10 items-center justify-center rounded-md border {{ $icon['selected'] ? 'border-theme-primary bg-theme-primary' : 'border-theme-outline-variant bg-theme-secondary' }}">
                    <native:hs-icon name="{{ $icon['name'] }}" size="18" tint="{{ $icon['selected'] ? 'on-primary' : 'on-surface' }}" label="{{ $icon['name'] }}" :decorative="false" />
                </native:pressable>
            @endforeach
            @for ($filler = count($row); $filler < $columns; $filler++)
                <native:column class="flex-1"></native:column>
            @endfor
        </native:row>
    @endforeach
</native:column>
