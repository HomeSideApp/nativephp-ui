<column class="w-full h-full gap-4 p-4 bg-theme-background">
    <row class="w-full items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Tokens</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3">

            <text class="text-base font-bold text-theme-on-surface">Light palette</text>
            @foreach ($light as $role => $hex)
                <row class="w-full items-center gap-3">
                    <column class="w-10 h-10 rounded-md border border-theme-outline" style="background-color: {{ $hex }}"></column>
                    <text class="text-sm text-theme-on-surface">{{ $role }}</text>
                    <text class="text-xs text-theme-on-surface-variant">{{ $hex }}</text>
                </row>
            @endforeach

            <divider />

            <text class="text-base font-bold text-theme-on-surface">Dark palette</text>
            @foreach ($dark as $role => $hex)
                <row class="w-full items-center gap-3">
                    <column class="w-10 h-10 rounded-md border border-theme-outline" style="background-color: {{ $hex }}"></column>
                    <text class="text-sm text-theme-on-surface">{{ $role }}</text>
                    <text class="text-xs text-theme-on-surface-variant">{{ $hex }}</text>
                </row>
            @endforeach

            <divider />

            <text class="text-base font-bold text-theme-on-surface">Radii (dp)</text>
            @foreach ($radius as $name => $dp)
                <row class="w-full items-center gap-3">
                    <column class="w-10 h-10 bg-theme-surface-variant rounded-[{{ $dp > 40 ? 20 : $dp }}]"></column>
                    <text class="text-sm text-theme-on-surface">radius-{{ $name }}</text>
                    <text class="text-xs text-theme-on-surface-variant">{{ $dp }}</text>
                </row>
            @endforeach

            <divider />

            <text class="text-base font-bold text-theme-on-surface">Typography</text>
            <native:text font="nunitosans-extrabold" class="text-xl text-theme-on-surface">Nunito Sans ExtraBold</native:text>
            <native:text font="nunitosans-bold" class="text-lg text-theme-on-surface">Nunito Sans Bold</native:text>
            <native:text font="nunitosans-semibold" class="text-base text-theme-on-surface">Nunito Sans SemiBold</native:text>
            <native:text font="inter" class="text-base text-theme-on-surface">Inter Regular 16 body</native:text>
            <native:text font="inter-medium" class="text-sm text-theme-on-surface">Inter Medium 14</native:text>
            <native:text font="inter-semibold" class="text-sm text-theme-on-surface">Inter SemiBold 14 label</native:text>
            <native:text font="inter-bold" class="text-sm text-theme-on-surface">Inter Bold 14</native:text>
            <native:text font="jetbrainsmono" class="text-sm text-theme-on-surface">JetBrains Mono 13 code</native:text>

        </column>
    </scroll-view>
</column>
