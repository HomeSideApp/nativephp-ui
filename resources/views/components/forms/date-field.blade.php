<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif
    <native:date-picker
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @if ($min !== '') min="{{ $min }}" @endif
        @if ($max !== '') max="{{ $max }}" @endif
        @change="handleChange"
    />
</native:column>
