@php
    $kb = in_array($keyboard, ['text', 'email', 'numeric', 'decimal', 'phone'], true) ? $keyboard : 'text';
    $minL = $minLines > 0 ? $minLines : null;
    $maxL = $maxLines > 0 ? $maxLines : null;
@endphp
<native:column class="w-full gap-1">
    @if ($label !== '')
        <native:text class="text-sm font-semibold text-theme-on-surface">{{ $label }}</native:text>
    @endif
    <native:outlined-text-input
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
