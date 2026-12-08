<style>
    :root {
        --graphite-sidebar: #0F0F10;
        --graphite-sidebar-raised: #1E1E21;
        --graphite-sidebar-border: #232326;
        --graphite-sidebar-text: #EDEDED;
        --graphite-sidebar-muted: #85858B;
        --graphite-bg: #FAFAFA;
        --graphite-card: #FFFFFF;
        --graphite-raised: #F4F4F5;
        --graphite-hairline: #E5E5E7;
        --graphite-hairline-strong: #D4D4D8;
        --graphite-bar-muted: #E4E4E7;
        --graphite-ink: #171717;
        --graphite-ink2: #525252;
        --graphite-muted: #737373;
        --graphite-positive: #16A34A;
        --graphite-negative: #DC2626;
        --graphite-negative-bg: #FEF2F2;
        --graphite-negative-border: #FECACA;
        --accent-primary: #5B21E6;
        --ease-unslop: cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* --------------------------------------------------------------------------
     * Base Canvas & Typography
     * ----------------------------------------------------------------------- */
    .fi-body {
        background-color: #FAFAFA !important;
        color: #171717 !important;
        font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif !important;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .reloo-mono,
    .font-mono,
    .tnum {
        font-family: 'Geist Mono', 'SF Mono', Menlo, Monaco, Consolas, monospace !important;
        font-variant-numeric: tabular-nums !important;
        font-feature-settings: "tnum" 1 !important;
    }

    .reloo-tnum {
        font-variant-numeric: tabular-nums;
        font-feature-settings: "tnum" 1;
    }

    .u-transition {
        transition-property: color, background-color, border-color, opacity, transform;
        transition-duration: 150ms;
        transition-timing-function: var(--ease-unslop);
    }

    /* --------------------------------------------------------------------------
     * Graphite Studio Sidebar (#0F0F10)
     * ----------------------------------------------------------------------- */
    .fi-sidebar {
        background-color: #0F0F10 !important;
        border-right: 1px solid #232326 !important;
        color: #85858B !important;
    }

    .fi-sidebar-header-ctn {
        background-color: #0F0F10 !important;
    }

    .fi-sidebar-header {
        height: 64px !important;
        min-height: 64px !important;
        padding: 0 20px !important;
        border-bottom: 1px solid #232326 !important;
        background-color: #0F0F10 !important;
        justify-content: flex-start !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .fi-sidebar-header .fi-logo {
        margin-inline-start: 0 !important;
        color: #EDEDED !important;
    }

    .fi-sidebar-header-logo-ctn {
        display: flex;
        align-items: center;
    }

    .fi-sidebar-header-logo-ctn a {
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .fi-sidebar-header-controls,
    .fi-sidebar .fi-global-search-ctn {
        display: none !important;
    }

    .fi-sidebar-nav {
        padding: 16px 12px !important;
        gap: 0 !important;
        flex: 1 1 auto !important;
    }

    .fi-sidebar-nav-groups {
        margin: 0 !important;
        gap: 0 !important;
    }

    .fi-sidebar-group {
        gap: 4px !important;
    }

    .fi-sidebar-group-items {
        gap: 4px !important;
    }

    .fi-sidebar-group-btn {
        padding: 20px 12px 8px !important;
        cursor: default !important;
        pointer-events: none;
    }

    .fi-sidebar-group-label {
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        color: #85858B !important;
    }

    .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group-btn > .fi-icon {
        display: none !important;
    }

    .fi-sidebar-item-btn {
        position: relative !important;
        height: 36px !important;
        padding: 0 12px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        line-height: 20px !important;
        color: #85858B !important;
        border: 1px solid transparent !important;
        gap: 12px !important;
        justify-content: flex-start !important;
        transition: color 150ms var(--ease-unslop), background-color 150ms var(--ease-unslop), border-color 150ms var(--ease-unslop) !important;
    }

    .fi-sidebar-item-label {
        font-size: 13px !important;
        line-height: 20px !important;
        font-weight: 400 !important;
        color: #85858B !important;
    }

    .fi-sidebar-item-btn > .fi-icon {
        width: 18px !important;
        height: 18px !important;
        color: #85858B !important;
        flex-shrink: 0;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover,
    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:focus-visible {
        background-color: rgba(30, 30, 33, 0.6) !important;
        color: #EDEDED !important;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover > .fi-sidebar-item-label,
    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover > .fi-icon,
    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:focus-visible > .fi-sidebar-item-label,
    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:focus-visible > .fi-icon {
        color: #EDEDED !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: #1E1E21 !important;
        border-color: #232326 !important;
        color: #EDEDED !important;
        font-weight: 500 !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        color: #EDEDED !important;
        font-weight: 500 !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: #EDEDED !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn::before {
        content: '';
        position: absolute;
        left: -1px;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 20px;
        border-radius: 2px;
        background-color: #5B21E6;
    }

    /* Sidebar Footer */
    .reloo-sidebar-footer {
        padding: 12px;
        border-top: 1px solid #232326;
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: auto;
        background-color: #0F0F10;
    }

    .reloo-sidebar-store-link {
        height: 36px;
        padding: 0 12px;
        border-radius: 8px;
        background-color: #1E1E21;
        border: 1px solid #232326;
        color: #EDEDED;
        font-size: 13px;
        line-height: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none;
        transition: background-color 150ms var(--ease-unslop);
    }

    .reloo-sidebar-store-link:hover {
        background-color: #27272A;
    }

    .reloo-sidebar-logout-btn {
        background: none;
        border: none;
        padding: 0;
        font-family: inherit;
        font-size: 12px;
        line-height: 16px;
        color: #85858B;
        cursor: pointer;
        transition: color 150ms var(--ease-unslop);
    }

    .reloo-sidebar-logout-btn:hover {
        color: #EDEDED;
    }

    /* --------------------------------------------------------------------------
     * Main Canvas & Top Page Header
     * ----------------------------------------------------------------------- */
    .fi-main {
        padding: 0 !important;
        max-width: none !important;
    }

    .fi-page-header-main-ctn {
        padding: 0 !important;
        row-gap: 0 !important;
    }

    .fi-header {
        background-color: #FFFFFF !important;
        border-bottom: 1px solid #E5E5E7 !important;
        min-height: 64px !important;
        padding: 12px 32px !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 16px !important;
    }

    .fi-header-heading {
        font-size: 18px !important;
        line-height: 24px !important;
        font-weight: 500 !important;
        letter-spacing: -0.01em !important;
        color: #171717 !important;
    }

    .fi-header-actions-ctn {
        align-self: center !important;
        align-items: center !important;
        gap: 12px !important;
    }

    .fi-page-main {
        padding: 32px !important;
        width: 100% !important;
        box-sizing: border-box;
    }

    .fi-page-content {
        gap: 24px !important;
    }

    .fi-resource-products.fi-resource-create-record-page .fi-page-main,
    .fi-resource-products.fi-resource-edit-record-page .fi-page-main {
        max-width: 780px !important;
        margin: 0 auto !important;
    }

    .fi-resource-orders.fi-resource-view-record-page .fi-page-main {
        max-width: 1080px !important;
        margin: 0 auto !important;
    }

    /* --------------------------------------------------------------------------
     * Shared Graphite Cards & Dashboard Widgets
     * ----------------------------------------------------------------------- */
    .reloo-graphite-card,
    .reloo-card,
    .u-card-graphite,
    .fi-section:not(.fi-section-not-contained),
    .fi-ta-ctn {
        background-color: #FFFFFF !important;
        border: 1px solid #E5E5E7 !important;
        border-radius: 16px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .fi-wi {
        gap: 24px !important;
    }

    .fi-wi-widget {
        height: 100%;
    }

    .fi-wi-widget > div {
        height: 100%;
    }

    .reloo-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1023px) {
        .reloo-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 639px) {
        .reloo-stats-grid {
            grid-template-columns: 1fr;
        }

        .fi-header {
            padding: 12px 16px !important;
        }

        .fi-page-main {
            padding: 16px !important;
        }
    }

    .reloo-stat-card {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 20px;
        text-decoration: none;
        transition: border-color 150ms var(--ease-unslop);
    }

    a.reloo-stat-card:hover {
        border-color: #D4D4D8 !important;
    }

    .reloo-chart-bar-muted {
        background-color: #E4E4E7;
        transition: background-color 150ms var(--ease-unslop);
    }

    .reloo-chart-bar-muted:hover {
        background-color: #D4D4D8;
    }

    .reloo-recent-row {
        transition: background-color 150ms var(--ease-unslop);
    }

    .reloo-recent-row:hover {
        background-color: #FAFAFA;
    }

    /* --------------------------------------------------------------------------
     * Shared Graphite Buttons
     * ----------------------------------------------------------------------- */
    .reloo-btn-primary,
    .reloo-btn-secondary,
    .reloo-btn-ghost,
    .reloo-btn-danger,
    .reloo-btn-trash {
        font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif !important;
        text-decoration: none !important;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        transition: color 150ms var(--ease-unslop), background-color 150ms var(--ease-unslop), border-color 150ms var(--ease-unslop) !important;
    }

    a.reloo-btn-primary,
    button.reloo-btn-primary:not(.fi-btn),
    a.reloo-btn-secondary,
    button.reloo-btn-secondary:not(.fi-btn),
    a.reloo-btn-ghost,
    button.reloo-btn-ghost:not(.fi-btn),
    a.reloo-btn-danger,
    button.reloo-btn-danger:not(.fi-btn) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .reloo-btn-primary,
    .fi-btn.reloo-btn-primary,
    .fi-btn.fi-color-primary:not(.fi-outlined):not(.reloo-btn-ghost):not(.reloo-btn-secondary):not(.reloo-btn-danger):not(.reloo-btn-trash) {
        background-color: #171717 !important;
        color: #FFFFFF !important;
        border: 1px solid #171717 !important;
        height: 36px;
        padding: 0 16px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        line-height: 20px !important;
        font-weight: 500 !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .reloo-btn-primary:hover,
    .fi-btn.reloo-btn-primary:hover,
    .fi-btn.fi-color-primary:not(.fi-outlined):not(.reloo-btn-ghost):not(.reloo-btn-secondary):not(.reloo-btn-danger):not(.reloo-btn-trash):hover {
        background-color: #2B2B2E !important;
        border-color: #2B2B2E !important;
        color: #FFFFFF !important;
    }

    .reloo-btn-primary > .fi-icon,
    .fi-btn.fi-color-primary:not(.fi-outlined) > .fi-icon {
        color: #FFFFFF !important;
    }

    .reloo-btn-secondary,
    .fi-btn.reloo-btn-secondary {
        background-color: #F4F4F5 !important;
        color: #171717 !important;
        border: 1px solid #E5E5E7 !important;
        border-radius: 8px !important;
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        padding: 0 12px !important;
        height: 32px;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .fi-header-actions-ctn .reloo-btn-secondary,
    .fi-header-actions-ctn .fi-btn.reloo-btn-secondary {
        height: 36px;
        padding: 0 14px !important;
        font-size: 13px !important;
        line-height: 20px !important;
    }

    .reloo-btn-secondary:hover,
    .fi-btn.reloo-btn-secondary:hover {
        background-color: #EAEAEB !important;
        border-color: #D4D4D8 !important;
        color: #171717 !important;
    }

    .reloo-btn-secondary > .fi-icon,
    .fi-btn.reloo-btn-secondary > .fi-icon {
        color: #525252 !important;
    }

    .reloo-btn-ghost,
    .fi-btn.reloo-btn-ghost {
        background-color: transparent !important;
        color: #525252 !important;
        border: 1px solid transparent !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        line-height: 20px !important;
        font-weight: 500 !important;
        height: 36px;
        padding: 0 12px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .reloo-btn-ghost:hover,
    .fi-btn.reloo-btn-ghost:hover {
        background-color: #F4F4F5 !important;
        color: #171717 !important;
    }

    .reloo-btn-ghost > .fi-icon,
    .fi-btn.reloo-btn-ghost > .fi-icon {
        color: #737373 !important;
    }

    .reloo-btn-ghost:hover > .fi-icon,
    .fi-btn.reloo-btn-ghost:hover > .fi-icon {
        color: #171717 !important;
    }

    .reloo-btn-danger,
    .fi-btn.reloo-btn-danger {
        background-color: #FEF2F2 !important;
        color: #DC2626 !important;
        border: 1px solid #FECACA !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        line-height: 20px !important;
        font-weight: 500 !important;
        height: 36px;
        padding: 0 14px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .reloo-btn-danger:hover,
    .fi-btn.reloo-btn-danger:hover {
        background-color: #FEE2E2 !important;
        border-color: #FCA5A5 !important;
        color: #DC2626 !important;
    }

    .reloo-btn-danger > .fi-icon,
    .fi-btn.reloo-btn-danger > .fi-icon {
        color: #DC2626 !important;
    }

    .reloo-btn-trash,
    .fi-icon-btn.reloo-btn-trash,
    .fi-btn.reloo-btn-trash {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        padding: 0 !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #FFFFFF !important;
        border: 1px solid #E5E5E7 !important;
        color: #DC2626 !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .reloo-btn-trash:hover,
    .fi-icon-btn.reloo-btn-trash:hover,
    .fi-btn.reloo-btn-trash:hover {
        background-color: #FEF2F2 !important;
        border-color: #FECACA !important;
        color: #DC2626 !important;
    }

    .reloo-btn-trash .fi-icon,
    .reloo-btn-trash svg {
        color: #DC2626 !important;
        width: 15px !important;
        height: 15px !important;
    }

    /* --------------------------------------------------------------------------
     * Status Dots, Grade Seals & Keycaps (Shared Components)
     * ----------------------------------------------------------------------- */
    .u-status-dot {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        font-size: 12px;
        line-height: 16px;
        font-weight: 500;
        white-space: nowrap;
        vertical-align: middle;
    }

    .u-status-dot--tag {
        padding: 4px 8px;
        border-radius: 6px;
        border-width: 1px;
        border-style: solid;
    }

    .u-dot {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        flex-shrink: 0;
        display: inline-block;
    }

    .u-grade-seal {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid #E5E5E7;
        background-color: #FFFFFF;
        font-family: 'Geist Mono', 'SF Mono', Menlo, monospace;
        font-size: 11px;
        line-height: 16px;
        font-weight: 500;
        color: #171717;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
        font-feature-settings: "tnum" 1;
    }

    .u-keycap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid #D4D4D8;
        background-color: #FFFFFF;
        font-family: 'Geist Mono', monospace;
        font-size: 11px;
        line-height: 14px;
        font-weight: 500;
        color: #737373;
    }

    /* --------------------------------------------------------------------------
     * Filament Table Polish
     * ----------------------------------------------------------------------- */
    .fi-ta-ctn {
        overflow: hidden !important;
    }

    .fi-ta-header-ctn,
    .fi-ta-header {
        border-bottom: 1px solid #E5E5E7 !important;
    }

    .fi-ta-header {
        padding: 20px 24px !important;
    }

    .fi-ta-header-heading {
        font-size: 15px !important;
        line-height: 20px !important;
        font-weight: 500 !important;
        color: #171717 !important;
    }

    .fi-ta-header-description {
        font-size: 12px !important;
        line-height: 16px !important;
        color: #737373 !important;
        margin-top: 4px !important;
    }

    .fi-ta-table {
        border-collapse: collapse;
    }

    .fi-ta-table thead tr,
    .fi-ta-header-cell {
        background-color: #F4F4F5 !important;
        border-bottom: 1px solid #E5E5E7 !important;
    }

    .fi-ta-table thead th,
    .fi-ta-header-cell-label {
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        color: #737373 !important;
    }

    .fi-ta-table thead th {
        padding-top: 12px !important;
        padding-bottom: 12px !important;
    }

    .fi-ta-table tbody {
        border-color: #E5E5E7 !important;
    }

    .fi-ta-table tbody tr {
        border-color: #E5E5E7 !important;
        transition: background-color 150ms var(--ease-unslop);
    }

    .fi-ta-table tbody tr:hover {
        background-color: #FAFAFA !important;
    }

    .fi-ta-text-item-label {
        font-size: 13px !important;
        line-height: 20px !important;
        color: #171717 !important;
    }

    .fi-ta-text-description {
        font-family: 'Geist Mono', monospace !important;
        font-size: 11px !important;
        line-height: 16px !important;
        color: #737373 !important;
        font-variant-numeric: tabular-nums;
    }

    .fi-resource-products .fi-ta-header-toolbar,
    .fi-resource-categories .fi-ta-header-toolbar,
    .fi-resource-orders .fi-ta-header-toolbar {
        display: none !important;
    }

    /* Clean Graphite Pagination */
    .fi-ta-ctn .fi-pagination {
        border-top: 1px solid #E5E5E7 !important;
        padding: 14px 24px !important;
        background-color: #FFFFFF !important;
    }

    .fi-pagination-overview {
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 400 !important;
        color: #737373 !important;
    }

    .fi-pagination-items {
        background-color: transparent !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        gap: 4px !important;
    }

    .fi-pagination-item {
        border: none !important;
    }

    .fi-pagination-item-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 8px !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 8px !important;
        border: 1px solid #E5E5E7 !important;
        background-color: #FFFFFF !important;
        transition: background-color 150ms var(--ease-unslop), border-color 150ms var(--ease-unslop);
    }

    .fi-pagination-item-btn:enabled:not(.fi-disabled):hover {
        background-color: #F4F4F5 !important;
        border-color: #D4D4D8 !important;
    }

    .fi-pagination-item-label {
        font-family: 'Geist Mono', monospace !important;
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        color: #525252 !important;
        padding: 0 !important;
    }

    .fi-pagination-item.fi-active .fi-pagination-item-btn {
        background-color: #171717 !important;
        border-color: #171717 !important;
    }

    .fi-pagination-item.fi-active .fi-pagination-item-label {
        color: #FFFFFF !important;
    }

    /* --------------------------------------------------------------------------
     * Filament Form & Section Polish
     * ----------------------------------------------------------------------- */
    .fi-section > .fi-section-header {
        padding: 20px 24px !important;
        border-bottom: 1px solid #E5E5E7 !important;
    }

    .fi-section.fi-section-has-header:not(.fi-collapsed) > .fi-section-content-ctn {
        border-top: none !important;
    }

    .fi-section-header-heading {
        font-size: 15px !important;
        line-height: 20px !important;
        font-weight: 500 !important;
        color: #171717 !important;
    }

    .fi-section-header-description {
        font-size: 12px !important;
        line-height: 16px !important;
        color: #737373 !important;
    }

    .fi-fo-field-wrp-label,
    .fi-fo-field-label-content {
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        color: #525252 !important;
    }

    .fi-input-wrp {
        background-color: #F4F4F5 !important;
        border: 1px solid #E5E5E7 !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        transition: background-color 150ms var(--ease-unslop), border-color 150ms var(--ease-unslop) !important;
    }

    .fi-input-wrp:not(.fi-disabled):focus-within {
        background-color: #FFFFFF !important;
        border-color: #5B21E6 !important;
        box-shadow: 0 0 0 2px rgba(91, 33, 230, 0.12) !important;
        --tw-ring-shadow: 0 0 #0000 !important;
    }

    .fi-input-wrp input,
    .fi-input-wrp textarea,
    .fi-input-wrp select {
        font-size: 13px !important;
        color: #171717 !important;
    }

    .reloo-input {
        width: 100%;
        height: 36px;
        padding: 0 12px;
        border-radius: 8px;
        background-color: #F4F4F5;
        border: 1px solid #E5E5E7;
        font-size: 13px;
        line-height: 20px;
        color: #171717;
        outline: none;
        transition: background-color 150ms var(--ease-unslop), border-color 150ms var(--ease-unslop);
    }

    .reloo-input:focus {
        background-color: #FFFFFF;
        border-color: #5B21E6;
        box-shadow: 0 0 0 2px rgba(91, 33, 230, 0.12);
    }

    .reloo-input::placeholder {
        color: #737373;
    }

    .fi-form-actions,
    .fi-sc-form .fi-sc-actions {
        padding-top: 20px !important;
        border-top: 1px solid #E5E5E7 !important;
        width: 100% !important;
    }

    .fi-form-actions .fi-ac,
    .fi-sc-form .fi-sc-actions .fi-ac {
        width: 100% !important;
        justify-content: flex-end !important;
    }

    /* --------------------------------------------------------------------------
     * Filament Segmented Tabs Polish (Orders)
     * ----------------------------------------------------------------------- */
    .fi-resource-orders .fi-tabs {
        display: inline-flex !important;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px !important;
        background-color: #FFFFFF !important;
        border: 1px solid #E5E5E7 !important;
        border-radius: 10px !important;
        padding: 4px !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        margin: 0 !important;
    }

    .fi-resource-orders .fi-tabs-item {
        height: 32px !important;
        padding: 0 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 500 !important;
        color: #525252 !important;
        background-color: transparent !important;
        transition: color 150ms var(--ease-unslop), background-color 150ms var(--ease-unslop) !important;
    }

    .fi-resource-orders .fi-tabs-item:not(.fi-active) .fi-tabs-item-label {
        color: #525252 !important;
    }

    .fi-resource-orders .fi-tabs-item:not(.fi-active):hover {
        background-color: #F4F4F5 !important;
        color: #171717 !important;
    }

    .fi-resource-orders .fi-tabs-item:not(.fi-active):hover .fi-tabs-item-label {
        color: #171717 !important;
    }

    .fi-resource-orders .fi-tabs-item.fi-active {
        background-color: #171717 !important;
        color: #FFFFFF !important;
    }

    .fi-resource-orders .fi-tabs-item.fi-active .fi-tabs-item-label {
        color: #FFFFFF !important;
    }
</style>
