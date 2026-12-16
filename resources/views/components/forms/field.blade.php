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
        @if ($minLines > 0) :min-lines="$minLines" @endif
        @if ($maxLines > 0) :max-lines="$maxLines" @endif
        @change="handleChange"
        @submit="handleSubmit"
    />
</native:column>
