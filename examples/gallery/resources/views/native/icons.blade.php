<column class="w-full h-full gap-4 p-4 bg-theme-background">
    <row class="w-full items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Icons</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3">

            <text class="text-base font-bold text-theme-on-surface">Invalid name (fallback)</text>
            <row class="w-full items-center gap-3">
                <native:hs-icon name="not-a-real-icon" size="32" tint="on-surface" label="Fallback icon" :decorative="false" />
                <native:hs-icon name="" size="24" tint="#B42318" />
                <native:hs-icon name="home" size="24" tint="nope" />
                <text class="text-sm text-theme-on-surface-variant">not-a-real-icon</text>
            </row>

            <divider />

            <text class="text-base font-bold text-theme-on-surface">Sizes 16 / 20 / 24 / 32</text>
            <row class="w-full row items-end gap-4">
                @foreach ($sizes as $size)
                    <column class="items-center gap-1">
                        <native:hs-icon name="home" :size="$size" tint="primary" />
                        <text class="text-xs text-theme-on-surface-variant">{{ $size }}</text>
                    </column>
                @endforeach
            </row>
            <row class="w-full row items-end gap-4">
                <native:hs-icon name="home" size="24" tint="on-surface-variant" />
                <native:hs-icon name="home" size="32" tint="on-surface-variant" />
            </row>

            <divider />

            <text class="text-base font-bold text-theme-on-surface">Catalog ({{ count($names) }})</text>

            @foreach ($names as $name)
                <row class="w-full items-center gap-3">
                    <native:hs-icon name="{{ $name }}" size="24" tint="on-surface" />
                    <text class="text-sm text-theme-on-surface">{{ $name }}</text>
                </row>
            @endforeach

        </column>
    </scroll-view>
</column>
