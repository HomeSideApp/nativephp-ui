<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <row class="w-full row items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Forms</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3">
            <native:hs-field label="Product name" value="{{ $fieldValue }}" placeholder="e.g. Milk" @value-changed="onFieldChanged" />
            <native:hs-field label="Email" value="" placeholder="you@example.com" keyboard="email" error="Enter a valid address" />
            <native:hs-field label="Disabled" value="read only" :disabled="true" />

            <native:hs-select-field label="Category" :options="$selectOptions" value="{{ $selectValue }}" @value-changed="onSelectChanged" />
            <native:hs-select-field label="With error" :options="$selectOptions" value="b" error="Choose one option" />

            <native:hs-toggle label="Sync on WiFi only" :value="$toggleValue" @value-changed="onToggleChanged" />
            <native:hs-toggle label="Disabled toggle" :value="false" :disabled="true" />

            <native:hs-search-bar value="{{ $searchValue }}" placeholder="Search products" @value-changed="onSearchChanged" @cleared="onSearchCleared" />
            <native:hs-search-bar value="milk" placeholder="With clear" :enabled="false" />

            <native:hs-separator />

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }}</text>
            <text class="text-xs text-theme-on-surface-variant">field={{ $fieldValue }} select={{ $selectValue }} toggle={{ $toggleValue ? 'on' : 'off' }} search={{ $searchValue }}</text>
        </column>
    </scroll-view>
</column>
