<div
    style="display: flex; align-items: center; gap: 8px;"
    x-data
    x-on:keydown.window="
        if ($event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) && !document.activeElement?.isContentEditable) {
            const el = document.getElementById('admin-order-search');
            if (el) {
                $event.preventDefault();
                el.focus();
            }
        }
    "
>
    <style>
        #admin-order-search {
            width: 256px;
            height: 36px;
            padding: 0 36px 0 36px;
            font-size: 13px;
            line-height: 20px;
            background-color: #F4F4F5;
            border: 1px solid #E5E5E7;
            border-radius: 8px;
            color: #171717;
            box-sizing: border-box;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
        }
        #admin-order-search::placeholder {
            color: #737373;
        }
        #admin-order-search:focus {
            background-color: #FFFFFF;
            border-color: #5B21E6;
            box-shadow: 0 0 0 3px rgba(91, 33, 230, 0.14);
            outline: none;
        }
        .reloo-order-search-reset {
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #525252;
            font-size: 12px;
            line-height: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }
        .reloo-order-search-reset:hover {
            background-color: #F4F4F5;
            color: #171717;
        }
    </style>

    <div style="position: relative; display: flex; align-items: center;">
        <span style="position: absolute; left: 12px; color: #737373; pointer-events: none; display: inline-flex; align-items: center;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
        </span>

        <input
            id="admin-order-search"
            type="text"
            wire:model.live.debounce.300ms="tableSearch"
            placeholder="Cari nomor invoice"
            autocomplete="off"
        >

        <span
            class="reloo-mono"
            style="position: absolute; right: 8px; pointer-events: none; display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 20px; padding: 0 5px; border-radius: 5px; background-color: #FFFFFF; border: 1px solid #D4D4D8; font-size: 11px; line-height: 1; color: #737373;"
        >/</span>
    </div>

    <button
        type="button"
        x-cloak
        x-show="$wire.tableSearch"
        x-on:click="$wire.set('tableSearch', '')"
        class="reloo-order-search-reset"
    >
        Reset
    </button>
</div>
