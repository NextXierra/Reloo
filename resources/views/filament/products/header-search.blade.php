<div
    x-data
    x-on:keydown.window="
        if ($event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) && !document.activeElement?.isContentEditable) {
            $event.preventDefault();
            $refs.productSearchInput?.focus();
        }
    "
    style="display:inline-flex;align-items:center;gap:8px;"
>
    <style>
        .reloo-header-search-input {
            width: 256px;
            height: 36px;
            padding: 0 36px 0 34px;
            font-size: 13px;
            line-height: 20px;
            background-color: #F4F4F5;
            border: 1px solid #E5E5E7;
            border-radius: 8px;
            color: #171717;
            outline: none;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
            box-sizing: border-box;
        }
        .reloo-header-search-input::placeholder {
            color: #737373;
        }
        .reloo-header-search-input:focus {
            background-color: #FFFFFF;
            border-color: #5B21E6;
            box-shadow: 0 0 0 3px rgba(91, 33, 230, 0.12);
        }
        @media (max-width: 640px) {
            .reloo-header-search-input {
                width: 190px;
            }
        }
    </style>

    <div style="position:relative;display:inline-flex;align-items:center;">
        <span style="position:absolute;left:11px;display:inline-flex;align-items:center;color:#737373;pointer-events:none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.3-4.3"/>
            </svg>
        </span>

        <input
            x-ref="productSearchInput"
            id="admin-product-search"
            type="text"
            wire:model.live.debounce.300ms="tableSearch"
            placeholder="Cari produk atau SKU"
            autocomplete="off"
            class="reloo-header-search-input"
        />

        <span
            class="reloo-mono"
            style="position:absolute;right:8px;pointer-events:none;background-color:#FFFFFF;border:1px solid #D4D4D8;border-radius:5px;padding:1px 6px;font-family:'Geist Mono',monospace;font-size:11px;line-height:16px;color:#737373;"
        >/</span>
    </div>

    @php
        $currentSearch = isset($getLivewire)
            ? ($getLivewire()?->tableSearch ?? '')
            : ($this->tableSearch ?? '');
    @endphp

    @if (filled($currentSearch))
        <button
            type="button"
            wire:click="$set('tableSearch', '')"
            class="reloo-btn-ghost"
            style="height:36px;padding:0 10px;border-radius:8px;background:transparent;border:none;font-size:12px;font-weight:500;color:#525252;cursor:pointer;"
        >
            Reset
        </button>
    @endif
</div>
