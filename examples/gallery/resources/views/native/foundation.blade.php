<column class="w-full h-full gap-3 p-4 bg-theme-background">
    <row class="w-full row items-center justify-between">
        <text class="text-xl font-bold text-theme-on-background">Foundation</text>
        <native:button size="sm" variant="ghost" @press="goBack">Back</native:button>
    </row>

    <scroll-view class="w-full flex-1">
        <column class="w-full gap-3">

            <native:hs-text text="display" variant="display" />
            <native:hs-text text="headline" variant="headline" />
            <native:hs-text text="title" variant="title" />
            <native:hs-text text="body" variant="body" />
            <native:hs-text text="label" variant="label" tone="primary" />
            <native:hs-text text="caption" variant="caption" tone="on-surface-variant" />
            <native:hs-text text="let x = 1;" variant="code" />
            <native:hs-text text="unknown variant falls back to body" variant="nope" />
            <native:hs-text text="maxLines=1: a long text that should be clipped by the native text element" :max-lines="1" />

            <native:hs-separator />

            <native:hs-section-header title="Section title" subtitle="With an action" action-label="See all" @action-requested="onHeaderAction" />
            <native:hs-section-header title="Without action" />

            <row class="w-full gap-2">
                <native:hs-button label="Primary" variant="primary" @pressed="onButtonPressed" />
                <native:hs-button label="Secondary" variant="secondary" @pressed="onButtonPressed" />
            </row>
            <row class="w-full gap-2">
                <native:hs-button label="Ghost" variant="ghost" size="sm" @pressed="onButtonPressed" />
                <native:hs-button label="Destructive" variant="destructive" size="sm" @pressed="onButtonPressed" />
            </row>
            <row class="w-full gap-2">
                <native:hs-button label="Disabled" :disabled="true" @pressed="onButtonPressed" />
                <native:hs-button label="Busy" :busy="true" @pressed="onButtonPressed" />
            </row>
            <row class="w-full gap-2">
                <native:hs-button label="With icon" icon="home" @pressed="onButtonPressed" />
                <native:hs-button label="Icon + bad name" icon="not-a-real-icon" variant="secondary" @pressed="onButtonPressed" />
            </row>

            <row class="w-full gap-2">
                <native:hs-icon-button icon="plus" label="Add product" @pressed="onIconButtonPressed" />
                <native:hs-icon-button icon="trash-2" label="Delete" size="sm" @pressed="onIconButtonPressed" />
                <native:hs-icon-button icon="plus" label="Disabled" :disabled="true" @pressed="onIconButtonPressed" />
                <native:hs-icon-button icon="plus" label="" />
            </row>

            <native:hs-separator tone="strong" />

            <row class="w-full gap-2">
                <native:hs-badge label="Neutral" />
                <native:hs-badge label="Accent" tone="accent" />
                <native:hs-badge label="Success" tone="success" icon="check" />
            </row>
            <row class="w-full gap-2">
                <native:hs-badge label="Warning" tone="warning" icon="alert-circle" />
                <native:hs-badge label="Info" tone="info" />
                <native:hs-badge label="Destructive" tone="destructive" />
                <native:hs-badge label="Unknown tone" tone="nope" />
            </row>

            <native:hs-progress :current="0" :total="0" label="0 of 0" />
            <native:hs-progress :current="5" :total="10" label="5 of 10" />
            <native:hs-progress :current="20" :total="10" label="20 of 10 (clamped)" />

            <row class="w-full gap-2">
                <native:hs-button label="Outline" variant="outline" @pressed="onButtonPressed" />
                <native:hs-icon-button icon="sliders-horizontal" label="Editar" variant="outline" @pressed="onIconButtonPressed" />
                <native:hs-icon-button icon="plus" label="Añadir" variant="primary" shape="circle" size="sm" @pressed="onIconButtonPressed" />
            </row>

            <row class="w-full gap-2">
                <native:hs-badge label="Activo" tone="accent" dot />
                <native:hs-badge label="Lácteos" tone="neutral" dot />
                <native:hs-badge label="Pendiente" tone="warning" />
            </row>

            <native:hs-card title="Casa (Hogar activo)" subtitle="Tarjeta sin imagen · 4 miembros" icon="home" :selected="true" @pressed="onCardPressed" />

            <column class="w-full gap-0 rounded-lg border border-theme-outline-variant bg-theme-surface">
                <native:hs-accordion-header title="Miembros del hogar" icon="users" count="3" :expanded="$membersExpanded" @toggle-requested="toggleMembers" />
                @if ($membersExpanded)
                    <column class="w-full gap-2 border-t border-theme-outline-variant bg-theme-background px-3 py-3">
                        <row class="w-full row items-center gap-2">
                            <column class="w-7 h-7 items-center justify-center rounded-full bg-theme-accent">
                                <text class="text-xs font-semibold text-theme-on-accent">T</text>
                            </column>
                            <text class="flex-1 text-sm text-theme-on-surface">Tú</text>
                            <text class="rounded-full bg-theme-secondary px-2 py-1 text-xs font-semibold text-theme-on-secondary">Admin</text>
                        </row>
                        <row class="w-full row items-center gap-2">
                            <column class="w-7 h-7 items-center justify-center rounded-full bg-theme-secondary">
                                <text class="text-xs font-semibold text-theme-on-secondary">A</text>
                            </column>
                            <text class="flex-1 text-sm text-theme-on-surface">Ana</text>
                            <text class="text-xs text-theme-on-surface-variant">Miembro</text>
                        </row>
                        <row class="w-full row items-center gap-2">
                            <native:hs-icon name="user-plus" size="16" tint="primary" />
                            <text class="text-sm font-semibold text-theme-primary">Invitar miembro</text>
                        </row>
                    </column>
                @endif
                <native:hs-accordion-header title="Notificaciones" icon="bell" :expanded="$notificationsExpanded" @toggle-requested="toggleNotifications" />
                @if ($notificationsExpanded)
                    <column class="w-full gap-2 border-t border-theme-outline-variant bg-theme-background px-3 py-3">
                        <text class="text-sm text-theme-on-surface">Cambios en la lista · Activado</text>
                    </column>
                @endif
            </column>

            <native:hs-card title="Card in foundation" @pressed="onCardPressed" />

            <text class="text-sm text-theme-on-surface">Last event: {{ $lastEvent }} ({{ $pressCount }})</text>
        </column>
    </scroll-view>
</column>
