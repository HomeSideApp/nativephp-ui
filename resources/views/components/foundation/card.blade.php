@php
    $surfaceClasses = $variantClass() === 'outlined'
        ? 'w-full gap-1 rounded-lg border border-theme-outline-variant bg-theme-surface p-4'
        : 'w-full gap-1 rounded-lg border border-theme-outline-variant bg-theme-surface p-4';
    $opacityClass = $disabled ? 'opacity-50' : '';
@endphp

<native:column class="{{ $surfaceClasses }} {{ $opacityClass }}">
    <native:pressable
        :disabled="$disabled"
        @press="requestPress"
        class="w-full gap-1"
    >
        <native:text class="text-base font-bold text-theme-on-surface">
            {{ $title }}
        </native:text>

        @if ($subtitle !== '')
            <native:text class="text-sm text-theme-on-surface-variant">
                {{ $subtitle }}
            </native:text>
        @endif
    </native:pressable>
</native:column>
