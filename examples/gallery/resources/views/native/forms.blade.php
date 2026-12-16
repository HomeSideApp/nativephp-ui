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

            <native:hs-select-field label="Category" :options="$selectOptions" value="{{ $selectValue }}" placeholder="Seleccionar" :expanded="$selectOpen" @toggle-requested="toggleSelect" @value-changed="onSelectChanged" @dismissed="dismissSelect" />
            <native:select label="Native select (mobile-ui)" :options="['Option A', 'Option B', 'Option C']" value="{{ $nativeSelect }}" @change="onNativeSelect" />
            <native:hs-select-field label="With error" :options="$selectOptions" value="b" placeholder="Seleccionar" error="Choose one option" :expanded="$errorSelectOpen" @toggle-requested="toggleErrorSelect" @value-changed="onErrorSelectChanged" @dismissed="dismissErrorSelect" />

            <native:hs-toggle label="Sync on WiFi only" :value="$toggleValue" @value-changed="onToggleChanged" />
            <native:hs-toggle label="Disabled toggle" :value="false" :disabled="true" />

            <native:hs-field label="Amount" value="24,50" suffix="€" keyboard="numeric" />
            <native:hs-field label="Notes" value="" placeholder="Extra details" :multiline="true" :min-lines="2" />

            <native:hs-checkbox-row item-id="item-1" label="Comprado" :checked="$bought" subtitle="Producto de la lista" @toggle-requested="onBoughtToggled" />

            <native:hs-stepper label="Raciones / Cantidad" :value="$quantity" :min="1" :max="10" @value-changed="onQuantityChanged" />

            <native:hs-color-picker label="Selector de color (categorías)" :colors="$swatches" value="{{ $categoryColor }}" @value-changed="onColorChanged" />

            <native:hs-date-field label="Fecha" value="{{ $date }}" placeholder="Elegir fecha" :expanded="$dateOpen" :view-year="$viewYear" :view-month="$viewMonth" @toggle-requested="toggleDate" @dismissed="dismissDate" @value-changed="onDateChanged" />

            <native:hs-search-bar label="Buscador / Añadir rápido" value="{{ $searchValue }}" placeholder="Buscar o añadir producto..." @value-changed="onSearchChanged" @cleared="onSearchCleared" />
            <native:hs-search-bar label="Search (disabled)" value="milk" placeholder="With clear" :enabled="false" />

            <native:hs-separator />

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }}</text>
            <text class="text-xs text-theme-on-surface-variant">field={{ $fieldValue }} select={{ $selectValue }} toggle={{ $toggleValue ? 'on' : 'off' }} search={{ $searchValue }}</text>
        </column>
    </scroll-view>
</column>
