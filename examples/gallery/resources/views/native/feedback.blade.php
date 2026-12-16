<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <row class="w-full row items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Feedback</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-4">
            <native:hs-empty-state title="No products yet" body="Add the first product to this list" icon="shopping-basket" action-label="Add product" @action-requested="onEmptyAction" />
            <native:hs-empty-state title="Nothing here" icon="nope-icon" />
            <native:hs-loading-state label="Loading products…" />
            <native:hs-loading-state label="Skeleton" variant="skeleton" />
            <native:hs-error-state title="Could not sync" message="Check your connection and try again" retry-label="Retry" @retry-requested="onRetry" />
            <native:hs-error-state title="Without retry" message="No action available" />
            <native:hs-button label="Open confirm dialog" variant="secondary" size="sm" @pressed="openDialog" />

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }} ({{ $count }})</text>

            <native:hs-confirm-dialog
                :visible="$dialogVisible"
                title="¿Eliminar elemento?"
                message="Esta acción no se puede deshacer."
                confirm-label="Eliminar"
                cancel-label="Cancelar"
                :destructive="true"
                @confirmed="confirmDialog"
                @dismissed="dismissDialog"
            />
        </column>
    </scroll-view>
</column>
