<native:row class="w-full row items-center gap-1 rounded-md bg-theme-secondary p-1">
    @foreach ($normalized as $index => $option)
        @php $selected = $option['id'] === $value; @endphp
        @if ($enabled && ! $selected)
            <native:pressable @press="select({{ $index }})" class="flex-1 rounded-md p-2">
                <native:row class="row items-center justify-center gap-1">
                    @if ($option['icon'] !== '')
                        <native:hs-icon name="{{ $option['icon'] }}" size="16" tint="on-surface-variant" />
                    @endif
                    <native:text class="text-sm font-semibold text-theme-on-surface-variant">{{ $option['label'] }}</native:text>
                </native:row>
            </native:pressable>
        @else
            <native:column class="flex-1 items-center justify-center rounded-md border p-2 {{ $selected ? 'bg-theme-surface border-theme-outline-variant' : 'bg-theme-secondary border-theme-secondary'.($enabled ? '' : ' opacity-50') }}">
                <native:row class="row items-center justify-center gap-1">
                    @if ($option['icon'] !== '')
                        <native:hs-icon name="{{ $option['icon'] }}" size="16" tint="{{ $selected ? 'on-surface' : 'on-surface-variant' }}" />
                    @endif
                    <native:text class="text-sm font-semibold {{ $selected ? 'text-theme-on-surface' : 'text-theme-on-surface-variant' }}">{{ $option['label'] }}</native:text>
                </native:row>
            </native:column>
        @endif
    @endforeach
</native:row>
