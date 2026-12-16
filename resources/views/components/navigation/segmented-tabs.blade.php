<native:row class="w-full row items-center gap-1 rounded-lg bg-theme-surface-variant p-1">
    @foreach ($normalized as $index => $option)
        @php $selected = $option['id'] === $value; @endphp
        @if ($enabled && ! $selected)
            <native:pressable @press="select({{ $index }})" class="flex-1 row items-center justify-center rounded-md bg-theme-surface-variant p-2">
                <native:text class="text-sm font-semibold text-theme-on-surface-variant">{{ $option['label'] }}</native:text>
            </native:pressable>
        @else
            <native:column class="flex-1 row items-center justify-center rounded-md p-2 {{ $selected ? 'bg-theme-primary' : 'bg-theme-surface-variant'.($enabled ? '' : ' opacity-50') }}">
                <native:text class="text-sm font-semibold {{ $selected ? 'text-theme-on-primary' : 'text-theme-on-surface-variant' }}">{{ $option['label'] }}</native:text>
            </native:column>
        @endif
    @endforeach
</native:row>
