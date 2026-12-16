<native:column class="w-full gap-2 rounded-lg border border-theme-outline-variant bg-theme-surface p-4">
    <native:row class="w-full row items-start gap-2">
        <native:column class="w-7 h-7 items-center justify-center rounded-full bg-theme-secondary">
            <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $number }}</native:text>
        </native:column>
        <native:column class="gap-1 flex-1">
            @if ($title !== '')
                <native:text class="text-base font-bold text-theme-on-surface">{{ $title }}</native:text>
            @endif
            @if ($text !== '')
                <native:text class="text-sm text-theme-on-surface-variant">{{ $text }}</native:text>
            @endif
        </native:column>
    </native:row>

    @if ($photos !== [])
        <native:row class="w-full row items-center gap-2">
            @foreach ($photos as $photo)
                <native:pressable @press="requestPhoto({{ $photo['index'] }})" ref="step-{{ $stepId }}-photo-{{ $photo['index'] }}" class="rounded-md border border-theme-outline-variant">
                    <native:image :src="$photo['source']" alt="" fit="cover" class="w-16 h-16 rounded-md" />
                </native:pressable>
            @endforeach
        </native:row>
    @endif

    @if ($normalizedTimers !== [])
        <native:row class="w-full row items-center gap-2">
            @foreach ($normalizedTimers as $timer)
                <native:pressable @press="requestTimer({{ $timer['index'] }})" ref="step-{{ $stepId }}-timer-{{ $timer['index'] }}" class="rounded-md bg-theme-secondary px-2 py-1">
                    <native:row class="row items-center gap-1">
                        <native:hs-icon name="timer" size="12" tint="on-secondary" />
                        <native:text class="text-xs font-semibold text-theme-on-secondary">{{ $timer['label'] }}</native:text>
                    </native:row>
                </native:pressable>
            @endforeach
        </native:row>
    @endif
</native:column>
