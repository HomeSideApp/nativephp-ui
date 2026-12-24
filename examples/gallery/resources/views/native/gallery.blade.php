<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <text class="text-xl font-bold text-theme-on-background">HomeSide UI Gallery</text>
    <text class="text-sm text-theme-on-surface-variant">Android first · M1</text>
    <divider />

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3">
            <row class="w-full gap-2">
                <native:button variant="secondary" size="sm" @press="cycleTheme">Theme: {{ \App\Support\ThemeMode::label($themeMode) }}</native:button>
            </row>
            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }} ({{ $pressCount }})</text>

            <text class="text-base font-bold text-theme-on-surface">Screens</text>
            <row class="w-full gap-2">
                <native:button variant="primary" size="sm" @press="openTokens">Tokens →</native:button>
                <native:button variant="primary" size="sm" @press="openIcons">Icons →</native:button>
                <native:button variant="primary" size="sm" @press="openAlerts">Alerts →</native:button>
                <native:button variant="primary" size="sm" @press="openShopping">Shopping →</native:button>
            </row>
            <row class="w-full gap-2">
                <native:button variant="secondary" size="sm" @press="openFoundation">Foundation</native:button>
                <native:button variant="secondary" size="sm" @press="openForms">Forms</native:button>
                <native:button variant="secondary" size="sm" @press="openFeedback">Feedback</native:button>
            </row>
            <row class="w-full gap-2">
                <native:button variant="primary" size="sm" @press="openKit">Kit T0 (sheet/multiselect/avatar) →</native:button>
            </row>
            <row class="w-full gap-2">
                <native:button variant="secondary" size="sm" @press="openNavigation">Navigation</native:button>
                <native:button variant="secondary" size="sm" @press="openPerformance">Perf</native:button>
            </row>

            <text class="text-base font-bold text-theme-on-surface">hs-card</text>
            <native:hs-card title="Filled card" subtitle="Pressable, default variant" @pressed="onCardPressed" />
            <native:hs-card title="Outlined card" subtitle="Outlined variant" variant="outlined" @pressed="onCardPressed" />
            <native:hs-card title="Title only" @pressed="onCardPressed" />
            <native:hs-card title="Disabled card" subtitle="Not pressable" :disabled="true" @pressed="onCardPressed" />
        </column>
    </scroll-view>
</column>
