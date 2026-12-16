<column class="w-full h-full bg-theme-background">
    <row class="w-full row items-center justify-between px-4 pt-3">
        <text class="text-xl font-bold text-theme-on-background">Performance · {{ count($items) }}</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <row class="w-full row items-center gap-2 px-4 pt-2">
        <native:hs-button label="100" size="sm" variant="{{ $count === 100 ? 'primary' : 'secondary' }}" @pressed="setCount(100)" />
        <native:hs-button label="500" size="sm" variant="{{ $count === 500 ? 'primary' : 'secondary' }}" @pressed="setCount(500)" />
        <native:hs-button label="1000" size="sm" variant="{{ $count === 1000 ? 'primary' : 'secondary' }}" @pressed="setCount(1000)" />
    </row>
    <row class="w-full row items-center gap-2 px-4 pb-2">
        <native:hs-button label="Grid" size="sm" variant="{{ $mode === 'grid' ? 'primary' : 'secondary' }}" @pressed="grid" />
        <native:hs-button label="List" size="sm" variant="{{ $mode === 'list' ? 'primary' : 'secondary' }}" @pressed="list" />
    </row>

    @if ($mode === 'grid')
        <native:lazy-grid columns="3" gap="8" class="w-full flex-1 px-4">
            @foreach ($items as $index => $item)
                <native:pressable :native:key="$item['id']" @press="tapItem({{ $index + 1 }})" class="rounded-md border border-theme-outline-variant bg-theme-surface p-2">
                    <native:column class="w-full items-center gap-1">
                        <native:text class="text-xs font-semibold text-theme-on-surface">{{ $item['title'] }}</native:text>
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $item['qty'] }}</native:text>
                    </native:column>
                </native:pressable>
            @endforeach
        </native:lazy-grid>
    @else
        <native:list class="w-full flex-1">
            @foreach ($items as $index => $item)
                <native:pressable :native:key="$item['id']" @press="tapItem({{ $index + 1 }})" class="w-full rounded-md border border-theme-outline-variant bg-theme-surface p-3">
                    <native:row class="w-full row items-center justify-between gap-2">
                        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $item['title'] }}</native:text>
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $item['qty'] }}</native:text>
                    </native:row>
                </native:pressable>
            @endforeach
        </native:list>
    @endif

    <text class="text-xs text-theme-on-surface-variant p-4">Last event: {{ $lastEvent }}</text>
</column>
