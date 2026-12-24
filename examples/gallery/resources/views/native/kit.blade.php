<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <row class="w-full row items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Kit T0</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-5 pb-8">
            <text class="text-sm text-theme-on-surface-variant">Last event: {{ $lastEvent }} ({{ $count }})</text>

            <text class="text-base font-bold text-theme-on-surface">hs-avatar</text>
            <row class="w-full row items-center gap-3">
                <native:hs-avatar name="Lucía Martín" size="sm" />
                <native:hs-avatar name="Lucía Martín" size="md" />
                <native:hs-avatar name="Lucía Martín" size="lg" />
                <native:hs-avatar name="Marta Ruiz" counter="+2" size="md" />
            </row>
            <row class="w-full row items-center gap-3">
                <native:hs-avatar initials="EP" size="sm" />
                <native:hs-avatar name="ánimo pérez" size="md" />
                <native:hs-avatar label="Sin nombre" size="lg" />
            </row>

            <text class="text-base font-bold text-theme-on-surface">hs-multiselect</text>
            <native:hs-multiselect
                label="Métodos de pago"
                :options="$methods"
                :values="$multiValues"
                :expanded="$multiExpanded"
                :search="$multiSearch"
                @toggle-requested="toggleMulti"
                @dismissed="dismissMulti"
                @search-changed="setMultiSearch"
                @value-changed="setMultiValues"
                @cleared="clearMulti"
            />
            <native:hs-multiselect label="Vacío" :options="[]" placeholder="Sin opciones" error="Campo requerido" />

            <text class="text-base font-bold text-theme-on-surface">hs-skeleton</text>
            <row class="w-full row items-center gap-3">
                <native:hs-skeleton variant="circle" />
                <column class="flex-1 gap-2">
                    <native:hs-skeleton variant="line" :lines="2" />
                </column>
            </row>
            <native:hs-skeleton variant="block" :height="56" />

            <text class="text-base font-bold text-theme-on-surface">hs-spinner</text>
            <row class="w-full row items-center gap-4">
                <native:hs-spinner />
                <native:hs-spinner size="sm" tone="primary" label="Sincronizando" />
            </row>

            <text class="text-base font-bold text-theme-on-surface">hs-sheet-header + hs-bottom-actions</text>
            <native:hs-sheet-header
                title="Editar lista semanal"
                description="Cambiá el nombre o el icono de la lista."
                @dismissed="headerDismissed"
            />
            <native:hs-bottom-actions
                primary-label="Guardar"
                secondary-label="Cancelar"
                bordered
                @primary-requested="saveSheet"
                @secondary-requested="cancelSheet"
            />

            <text class="text-base font-bold text-theme-on-surface">Diálogo centrado (hs-dialog, diseño movil-fix)</text>
            <native:button variant="primary" @press="openDialog">Abrir diálogo (editar lista)</native:button>
            <native:hs-dialog :visible="$dialogVisible" @dismiss="closeDialog">
                <column class="w-full">
                    <row class="w-full row items-center gap-2 p-4 pb-3">
                        <text class="text-lg font-bold text-theme-on-surface">Editar lista</text>
                        <row class="row items-center gap-1 rounded-full border border-theme-outline-variant px-2 py-0.5">
                            <native:hs-icon name="home" size="12" tint="on-surface-variant" />
                            <text class="text-[11px] font-semibold text-theme-on-surface-variant">Hogar: Casa</text>
                        </row>
                        <column class="flex-1"></column>
                        <native:hs-icon-button icon="x" label="Cerrar" size="sm" variant="ghost" @pressed="closeDialog" />
                    </row>

                    <column class="w-full px-4">
                        <column class="w-full h-[96] items-center justify-center gap-1 rounded-md bg-theme-secondary">
                            <native:hs-icon name="image" size="20" tint="primary" />
                            <text class="text-xs text-theme-on-surface-variant">Foto opcional de portada</text>
                        </column>
                    </column>

                    <column class="w-full gap-3 p-4 pt-3">
                        <native:hs-field label="Nombre" :value="$listName" @value-changed="setListName" />
                        <text class="text-sm font-semibold text-theme-on-surface">Icono</text>
                        <native:hs-icon-picker :icons="$listIcons" :selected="$listIcon" :columns="6" @selected="setListIcon" />
                    </column>

                    <row class="w-full row items-center gap-2 border-t border-theme-outline-variant p-4 pt-3">
                        <native:hs-button label="Eliminar" icon="trash-2" variant="destructive-outline" size="sm" @pressed="deleteFromDialog" />
                        <column class="flex-1"></column>
                        <native:hs-button label="Cancelar" variant="outline" size="sm" @pressed="closeDialog" />
                        <native:hs-button label="Guardar" icon="check" size="sm" @pressed="saveDialog" />
                    </row>
                </column>
            </native:hs-dialog>

            <text class="text-base font-bold text-theme-on-surface">Sheet del diseño (detents="fit")</text>
            <native:button variant="primary" @press="openSheet">Abrir sheet</native:button>
            <native:button variant="secondary" @press="openConfirm">Abrir confirmación (sheet)</native:button>

            <native:bottom-sheet :visible="$sheetVisible" @dismiss="closeSheet" detents="fit">
                <column class="w-full gap-3 p-4">
                    <native:hs-sheet-header
                        title="Editar lista semanal"
                        description="Sheet content-sized: toma la altura de su contenido, no abre a pantalla completa."
                        @dismissed="closeSheet"
                    />
                    <text class="text-sm text-theme-on-surface-variant">Cuerpo del sheet. El footer va separado con un borde superior.</text>
                    <native:hs-bottom-actions
                        primary-label="Guardar"
                        secondary-label="Cancelar"
                        bordered
                        @primary-requested="saveSheet"
                        @secondary-requested="cancelSheet"
                    />
                </column>
            </native:bottom-sheet>

            <native:hs-confirm-dialog
                :visible="$confirmVisible"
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
