<column class="w-full h-full bg-theme-background">
    <native:stack class="w-full h-full">
        <native:column class="w-full h-full gap-4 p-4">
            <row class="w-full row items-center justify-between">
                <text class="text-xl font-bold text-theme-on-background">Alerts</text>
                <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
            </row>

            <row class="w-full row items-center justify-between">
                <text class="text-sm text-theme-on-surface-variant">Last event: {{ $lastEvent }}</text>
                <text class="text-xs text-theme-on-surface-variant">Toasts: {{ count($toasts) }}</text>
            </row>

            <column class="gap-1">
                <text class="text-[28] font-extrabold text-theme-on-background">Alertas y notificaciones</text>
                <text class="text-sm text-theme-on-surface-variant">Avisos breves al crear, editar, eliminar o perder conexión.</text>
            </column>

            <column class="w-full gap-3 rounded-lg border border-theme-outline-variant bg-theme-surface p-3">
                <row class="w-full row items-center justify-between gap-2">
                    <text class="text-xl font-bold text-theme-on-surface">Probar estados</text>
                    <native:hs-button label="Restablecer" icon="rotate-ccw" variant="secondary" size="sm" @pressed="resetToasts" />
                </row>
                <row class="w-full gap-2">
                    <native:hs-button label="Creado" icon="check-circle-2" size="sm" @pressed="spawnSuccess" />
                    <native:hs-button label="Eliminado" icon="trash-2" variant="secondary" size="sm" @pressed="spawnDeleted" />
                </row>
                <row class="w-full gap-2">
                    <native:hs-button label="Sin conexión" icon="alert-triangle" variant="outline" size="sm" @pressed="spawnWarning" />
                    <native:hs-button label="Error" icon="alert-circle" variant="destructive" size="sm" @pressed="spawnError" />
                </row>
            </column>

            <text class="text-xs text-theme-on-surface-variant">En contexto · Lista de la compra</text>
            <row class="w-full gap-2">
                <native:hs-product-tile item-id="huevos" title="Huevos" quantity-label="6 ud" icon="egg" category-color="#42A5F5" />
                <native:hs-product-tile item-id="zanahorias" title="Zanahorias" quantity-label="500 g" icon="carrot" category-color="#26A69A" />
                <native:hs-product-tile item-id="pan" title="Pan" quantity-label="1 barra" icon="croissant" category-color="#FFA726" />
            </row>
        </native:column>

        <native:column class="absolute bottom-0 left-0 right-0 gap-2 p-4">
            @foreach ($toasts as $toast)
                @if ($toast['tone'] === 'error')
                    <native:hs-toast
                        key="toast-{{ $toast['id'] }}"
                        :tone="$toast['tone']"
                        :title="$toast['title']"
                        :description="$toast['description']"
                        :action-label="$toast['action']"
                        @action-requested="retryToast({{ $toast['id'] }})"
                        @dismissed="dismissToast({{ $toast['id'] }})"
                    />
                @elseif ($toast['tone'] === 'deleted')
                    <native:hs-toast
                        key="toast-{{ $toast['id'] }}"
                        :tone="$toast['tone']"
                        :title="$toast['title']"
                        :description="$toast['description']"
                        :action-label="$toast['action']"
                        @action-requested="undoToast({{ $toast['id'] }})"
                        @dismissed="dismissToast({{ $toast['id'] }})"
                    />
                @else
                    <native:hs-toast
                        key="toast-{{ $toast['id'] }}"
                        :tone="$toast['tone']"
                        :title="$toast['title']"
                        :description="$toast['description']"
                        @dismissed="dismissToast({{ $toast['id'] }})"
                    />
                @endif
            @endforeach
        </native:column>
    </native:stack>
</column>
