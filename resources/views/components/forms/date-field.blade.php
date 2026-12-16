<native:column class="w-full">
    <native:date-picker
        label="{{ $label }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @if ($min !== '') min="{{ $min }}" @endif
        @if ($max !== '') max="{{ $max }}" @endif
        @change="handleChange"
    />
</native:column>
