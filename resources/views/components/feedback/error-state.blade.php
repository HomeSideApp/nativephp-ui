<native:column class="w-full column items-center gap-2 p-6">
    <native:hs-icon name="alert-circle" size="32" tint="destructive-text" />
    <native:text font="nunitosans-bold" class="text-xl text-theme-on-surface">{{ $title }}</native:text>
    @if ($message !== '')
        <native:text class="text-sm text-theme-on-surface-variant">{{ $message }}</native:text>
    @endif
    @if ($retryLabel !== '')
        <native:button variant="secondary" size="sm" @press="requestRetry">{{ $retryLabel }}</native:button>
    @endif
</native:column>
