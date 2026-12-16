<native:row class="w-full row items-center gap-1">
    @foreach ($normalized as $index => $step)
        @php
            $isCurrent = $index === $currentStep;
            $isPast = $index < $currentStep;
            $classes = 'flex-1 rounded-md px-1 py-2 '.($isCurrent ? 'bg-theme-primary text-theme-on-primary' : 'bg-theme-secondary text-theme-on-secondary');
            $jumpable = $allowJump && ! $isCurrent;
        @endphp
        @if ($jumpable)
            <native:pressable @press="select({{ $index }})" ref="step-{{ $step['id'] }}" class="{{ $classes }}">
                <native:row class="row items-center justify-center">
                    <native:text class="text-xs font-semibold {{ $isCurrent ? 'text-theme-on-primary' : 'text-theme-on-secondary' }}">{{ $step['label'] }}</native:text>
                </native:row>
            </native:pressable>
        @else
            <native:column class="{{ $classes }} items-center justify-center">
                <native:row class="row items-center justify-center">
                    <native:text class="text-xs font-semibold {{ $isCurrent ? 'text-theme-on-primary' : 'text-theme-on-secondary' }}">{{ $step['label'] }}</native:text>
                </native:row>
            </native:column>
        @endif
    @endforeach
</native:row>
