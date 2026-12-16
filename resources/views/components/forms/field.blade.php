@php
    $kb = in_array($keyboard, ['text', 'email', 'numeric', 'phone'], true) ? $keyboard : 'text';
@endphp
<native:column class="w-full">
    <native:outlined-text-input
        label="{{ $label }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        supporting="{{ $error }}"
        prefix="{{ $prefix }}"
        suffix="{{ $suffix }}"
        keyboard="{{ $kb }}"
        :disabled="$disabled"
        :multiline="$multiline"
        @change="handleChange"
        @submit="handleSubmit"
    />
</native:column>
