<span class="saasify-context" aria-hidden="true">
    <span class="saasify-context-divider"></span>
    {{ filament()->getTenant() ? filament()->getTenantName(filament()->getTenant()) : __('saasify::ui.workspace') }}
</span>
