<column class="w-full h-full bg-theme-background">
    <row class="w-full row items-center justify-between px-4 pt-3">
        <text class="text-xl font-bold text-theme-on-background">Shopping</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3 p-4">

            <native:hs-dropdown
                label="{{ $household === 'casa' ? 'Casa' : 'Piso playa' }}"
                icon="users"
                @toggle-requested="toggleHousehold"
            />
            @if ($householdOpen)
                <native:hs-dropdown-menu
                    :options="[['id' => 'casa', 'label' => 'Casa', 'icon' => 'home'], ['id' => 'playa', 'label' => 'Piso playa', 'icon' => 'sun']]"
                    value="{{ $household }}"
                    action-label="Crear nuevo hogar"
                    :expanded="true"
                    @select-requested="selectHousehold"
                    @action-requested="createHousehold"
                />
            @endif

            <text class="text-base font-bold text-theme-on-surface">Listas</text>
            @foreach ($lists as $list)
                <native:hs-shopping-list-card
                    key="list-{{ $list['id'] }}"
                    :list-id="$list['id']"
                    :title="$list['title']"
                    :completed="$list['completed']"
                    :total="$list['total']"
                    :scope-label="$list['scope']"
                    :tint="$list['tint']"
                    @open-requested="openList"
                    @menu-requested="menuList"
                />
            @endforeach

            <native:hs-separator />

            <text class="text-base font-bold text-theme-on-surface">Compra semanal · cuadrícula</text>
            @foreach ($grouped as $group)
                <column class="w-full gap-2">
                    <native:hs-category-header
                        key="category-{{ $group['category']['id'] }}"
                        :category-id="$group['category']['id']"
                        :title="$group['category']['title']"
                        :count="$group['count']"
                        :expanded="$group['category']['expanded']"
                        :tint="$group['category']['tint']"
                        @toggle-requested="toggleCategory"
                    />
                    @if ($group['category']['expanded'])
                        @foreach ($group['rows'] as $chunk)
                            <row class="w-full gap-2">
                                @foreach ($chunk as $item)
                                    <native:hs-product-tile
                                        key="product-{{ $item['id'] }}"
                                        :item-id="$item['id']"
                                        :title="$item['title']"
                                        :quantity-label="$item['qty']"
                                        :icon="$item['icon']"
                                        :category-color="$item['color']"
                                        :checked="$item['checked']"
                                        :pending="$item['pending']"
                                        :failed="$item['failed']"
                                        :disabled="$item['disabled']"
                                        @toggle-requested="toggleItem"
                                        @edit-requested="editItem"
                                    />
                                @endforeach
                            </row>
                        @endforeach
                    @endif
                </column>
            @endforeach

            <native:hs-separator />

            <text class="text-base font-bold text-theme-on-surface">Compra semanal · lista</text>
            @foreach ($rows as $item)
                <native:hs-product-row
                    key="row-{{ $item['id'] }}"
                    :item-id="$item['id']"
                    :title="$item['title']"
                    :quantity-label="$item['qty']"
                    :icon="$item['icon']"
                    :category-color="$item['color']"
                    :checked="$item['checked']"
                    :pending="$item['pending']"
                    :failed="$item['failed']"
                    :disabled="$item['disabled']"
                    @toggle-requested="toggleItem"
                    @edit-requested="editItem"
                />
            @endforeach

            <native:hs-button label="Reordenar (último al inicio)" variant="secondary" size="sm" @pressed="moveLastToFirst" />

            <native:hs-separator />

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

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }}</text>
        </column>
    </scroll-view>
</column>
