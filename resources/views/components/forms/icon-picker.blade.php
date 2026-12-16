<native:column class="w-full gap-2">
    @foreach ($rows as $row)
        <native:row class="w-full row items-center gap-2">
            @foreach ($row as $icon)
                <native:pressable @press="select({{ $icon['index'] }})" ref="icon-{{ $icon['name'] }}" class="flex-1 items-center justify-center rounded-md border p-2 {{ $icon['selected'] ? 'border-theme-primary bg-theme-secondary' : 'border-theme-outline-variant bg-theme-surface' }}">
                    <native:hs-icon name="{{ $icon['name'] }}" size="20" tint="{{ $icon['selected'] ? 'primary' : 'on-surface' }}" label="{{ $icon['name'] }}" :decorative="false" />
                </native:pressable>
            @endforeach
            @for ($filler = count($row); $filler < $columns; $filler++)
                <native:column class="flex-1"></native:column>
            @endfor
        </native:row>
    @endforeach
</native:column>
