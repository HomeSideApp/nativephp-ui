<column class="w-full h-full bg-theme-background">
    <native:stack class="w-full h-full">
    <native:column class="w-full h-full">
    <row class="w-full row items-center justify-between px-4 pt-3">
        <text class="text-xl font-bold text-theme-on-background">Shopping kit</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3 p-4">

            <row class="w-full row items-start">
                <native:hs-dropdown
                    label="{{ $household === 'casa' ? 'Casa' : 'Piso playa' }}"
                    icon="users"
                    @toggle-requested="toggleHousehold"
                />
            </row>

            <text class="text-base font-bold text-theme-on-surface">Recipe card (media)</text>
            <native:hs-recipe-card
                recipe-id="pesto"
                title="Pasta al pesto de albahaca"
                image-source="{{ $recipeImage }}"
                image-alt="Pasta al pesto de albahaca"
                badge-label="Fácil"
                :body="'Cena rápida entre semana con albahaca fresca, piñones tostados y parmesano rallado.'"
                :meta="[['icon' => 'clock', 'label' => '25 min'], ['icon' => 'utensils', 'label' => '7 productos'], ['icon' => 'chef-hat', 'label' => '3 utensilios']]"
                @open-requested="openRecipe"
            />
            <native:hs-recipe-card
                recipe-id="noimg"
                title="Tortilla de patatas"
                :body="'Sin imagen: se muestra el placeholder con icono.'"
                :meta="[['icon' => 'clock', 'label' => '30 min']]"
                @open-requested="openRecipe"
            />

            <text class="text-base font-bold text-theme-on-surface">Active card (text only + data)</text>
            <native:hs-card
                title="Casa (Hogar activo)"
                subtitle="Tarjeta sin imagen · 4 miembros"
                icon="home"
                :selected="true"
                badge-label="Activo"
                :badge-dot="true"
                :body="'Ejemplo de tarjeta sin fotografía en estado seleccionado, con borde primario e insignia de activo.'"
                footer-start="18 ítems · 24 recetas"
                footer-end="428,50 €"
                @pressed="pressCard"
            />

            <text class="text-base font-bold text-theme-on-surface">Food tiles</text>
            <row class="w-full gap-2">
                <native:hs-product-tile item-id="huevos" title="Huevos" quantity-label="6 ud" icon="egg" category-color="#42A5F5" :checked="$items['huevos']['checked']" :pending="$items['huevos']['pending']" :failed="$items['huevos']['failed']" @toggle-requested="toggleItem" @edit-requested="editItem" />
                <native:hs-product-tile item-id="zanahorias" title="Zanahorias" quantity-label="500 g" icon="carrot" category-color="#26A69A" :checked="$items['zanahorias']['checked']" :pending="$items['zanahorias']['pending']" :failed="$items['zanahorias']['failed']" @toggle-requested="toggleItem" @edit-requested="editItem" />
                <native:hs-product-tile item-id="pan" title="Pan" quantity-label="1 barra" icon="croissant" category-color="#FFA726" :checked="$items['pan']['checked']" :pending="$items['pan']['pending']" :failed="$items['pan']['failed']" @toggle-requested="toggleItem" @edit-requested="editItem" />
            </row>
            <row class="w-full gap-2">
                <native:hs-product-tile item-id="leche" title="Leche" quantity-label="2 L" icon="milk" category-color="#42A5F5" :failed="true" @toggle-requested="toggleItem" @edit-requested="editItem" />
                <native:hs-product-tile item-id="disabled" title="Disabled" quantity-label="1 ud" icon="apple" category-color="not-a-hex" :disabled="true" />
            </row>

            <text class="text-base font-bold text-theme-on-surface">Food rows</text>
            <native:hs-product-row item-id="huevos" title="Huevos" quantity-label="6 ud" icon="egg" category-color="#42A5F5" :checked="$items['huevos']['checked']" @toggle-requested="toggleItem" @edit-requested="editItem" />
            <native:hs-product-row item-id="pan" title="Pan" quantity-label="1 barra" icon="croissant" category-color="#FFA726" :pending="$items['pan']['pending']" @toggle-requested="toggleItem" @edit-requested="editItem" />

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }}</text>
        </column>
    </scroll-view>
    </native:column>

    @if ($householdOpen)
        <native:column class="absolute top-[112] left-4 w-[260]">
            <native:hs-dropdown-menu
                :options="[['id' => 'casa', 'label' => 'Casa', 'icon' => 'home'], ['id' => 'playa', 'label' => 'Piso playa', 'icon' => 'sun']]"
                value="{{ $household }}"
                action-label="Crear nuevo hogar"
                :expanded="true"
                @select-requested="selectHousehold"
                @action-requested="createHousehold"
            />
        </native:column>
    @endif
    </native:stack>
</column>
