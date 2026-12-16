<native:column class="w-full">
    <native:checkbox
        label="{{ $label }}"
        :value="$checked"
        :disabled="$disabled"
        supporting="{{ $subtitle }}"
        @change="handleChange"
    />
</native:column>
