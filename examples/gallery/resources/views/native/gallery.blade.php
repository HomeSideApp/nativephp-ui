<column class="w-full h-full gap-4 p-4 bg-theme-background">
    <text class="text-xl font-bold text-theme-on-background">HomeSide UI Gallery</text>
    <text class="text-sm text-theme-on-surface-variant">Android first · UI-002 bootstrap</text>

    <divider />

    <text class="text-base font-bold text-theme-on-surface">hs-card</text>

    <native:hs-card
        title="Filled card"
        subtitle="Pressable, default variant"
        @pressed="onCardPressed"
    />

    <native:hs-card
        title="Outlined card"
        subtitle="Outlined variant"
        variant="outlined"
        @pressed="onCardPressed"
    />

    <native:hs-card
        title="Title only"
        @pressed="onCardPressed"
    />

    <native:hs-card
        title="Disabled card"
        subtitle="Not pressable"
        :disabled="true"
        @pressed="onCardPressed"
    />

    <row class="w-full gap-2">
        <native:button variant="secondary" size="sm" @press="cycleTheme">Theme: {{ \App\Support\ThemeMode::label($themeMode) }}</native:button>
    </row>

    <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }} ({{ $pressCount }})</text>

    <row class="w-full gap-2">
        <native:button variant="primary" size="md" @press="openTokens">Tokens →</native:button>
        <native:button variant="secondary" size="md" @press="openIcons">Icons →</native:button>
    </row>
    <row class="w-full gap-2">
        <native:button variant="secondary" size="sm" @press="openFoundation">Foundation</native:button>
        <native:button variant="secondary" size="sm" @press="openForms">Forms</native:button>
    </row>
    <row class="w-full gap-2">
        <native:button variant="secondary" size="sm" @press="openFeedback">Feedback</native:button>
        <native:button variant="secondary" size="sm" @press="openNavigation">Navigation</native:button>
        <native:button variant="secondary" size="sm" @press="openAlerts">Alerts</native:button>
    </row>
</column>
