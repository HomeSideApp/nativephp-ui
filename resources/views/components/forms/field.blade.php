@php
    $kb = in_array($keyboard, ['text', 'email', 'numeric', 'phone'], true) ? $keyboard : 'text';
    $minL = $minLines > 0 ? $minLines : null;
    $maxL = $maxLines > 0 ? $maxLines : null;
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
        :min-lines="$minL"
        :max-lines="$maxL"
        @change="handleChange"
        @submit="handleSubmit"
    />
</native:column>
