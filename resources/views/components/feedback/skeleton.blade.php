<native:column class="w-full gap-2">
    @if ($shape === 'circle')
        <native:column class="{{ $width }} rounded-full bg-theme-secondary" style="width: 40px; height: 40px;"></native:column>
    @elseif ($shape === 'block')
        <native:column class="{{ $width }} rounded-md bg-theme-secondary" style="height: {{ max(8, $height) }}px;"></native:column>
    @else
        @for ($i = 0; $i < $count; $i++)
            @php
                $barWidth = $count === 1 ? $width : ($i === $count - 1 ? 'w-1/2' : 'w-3/4');
            @endphp
            <native:column class="{{ $barWidth }} h-3 rounded-md bg-theme-secondary"></native:column>
        @endfor
    @endif
</native:column>
