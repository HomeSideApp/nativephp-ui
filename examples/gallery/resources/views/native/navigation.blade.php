<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <row class="w-full row items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Navigation</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <native:hs-segmented-tabs :options="$tabs" value="{{ $tab }}" @value-changed="onTabChanged" />
    <native:hs-segmented-tabs :options="$tabs" value="recipes" :enabled="false" />
    <native:hs-section-header title="Active tab" subtitle="{{ $tab }}" />

    <native:hs-wizard-stepper :steps="$wizardSteps" :current-step="$wizardIndex" :allow-jump="true" @step-requested="onStepRequested" />
    <text class="text-xs text-theme-on-surface-variant">wizard step: {{ $wizardStep }}</text>

    <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }}</text>
</column>
