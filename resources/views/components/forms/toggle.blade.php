<native:column class="w-full">
    <native:toggle
        label="{{ $label }}"
        :value="$value"
        :disabled="$disabled"
        @change="handleChange"
    />
</native:column>
