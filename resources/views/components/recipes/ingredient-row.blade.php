<native:column class="w-full">
    <native:checkbox
        label="{{ $name }}"
        supporting="{{ $quantityLabel }}"
        :value="$checked"
        :disabled="! $enabled"
        @change="handleChange"
    />
</native:column>
