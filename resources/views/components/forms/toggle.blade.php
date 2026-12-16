<native:column class="w-full">
    <native:toggle
        label="{{ $label }}"
        :value="{{ $value ? 'true' : 'false' }}"
        :disabled="{{ $disabled ? 'true' : 'false' }}"
        @change="handleChange"
    />
</native:column>
