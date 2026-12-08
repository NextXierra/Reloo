<section
    class="reloo-graphite-card"
    style="background-color:#FFFFFF;border:1px solid #E5E5E7;border-radius:16px;padding:24px;box-shadow:none;"
>
    <style>
        .reloo-quick-cat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: end;
            margin-top: 16px;
        }
        @media (max-width: 768px) {
            .reloo-quick-cat-grid {
                grid-template-columns: 1fr;
            }
        }
        .reloo-quick-cat-input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            background-color: #F4F4F5;
            border: 1px solid #E5E5E7;
            border-radius: 8px;
            color: #171717;
            outline: none;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
            box-sizing: border-box;
        }
        .reloo-quick-cat-input::placeholder {
            color: #737373;
        }
        .reloo-quick-cat-input:focus {
            background-color: #FFFFFF;
            border-color: #5B21E6;
            box-shadow: 0 0 0 3px rgba(91, 33, 230, 0.12);
        }
        .reloo-quick-cat-submit {
            height: 40px;
            padding: 0 16px;
            border-radius: 8px;
            background-color: #171717;
            color: #FFFFFF;
            border: none;
            font-size: 13px;
            line-height: 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 150ms ease;
        }
        .reloo-quick-cat-submit:hover {
            background-color: #2B2B2E;
        }
        .reloo-quick-cat-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
    </style>

    <div>
        <h2 style="margin:0;font-size:15px;line-height:20px;font-weight:500;color:#171717;">
            Tambah kategori baru
        </h2>
        <p style="margin:4px 0 0 0;font-size:13px;line-height:20px;color:#737373;">
            Kelompokkan produk ke dalam kategori etalase seperti Sepatu, Tas, atau Jam Tangan
        </p>
    </div>

    <form wire:submit="createQuickCategory" class="reloo-quick-cat-grid">
        <div>
            <label
                for="quick-category-name"
                style="display:block;margin-bottom:8px;font-size:12px;line-height:16px;font-weight:500;color:#525252;"
            >
                Nama kategori
            </label>
            <input
                id="quick-category-name"
                type="text"
                wire:model="quickName"
                required
                placeholder="Contoh: Aksesoris"
                class="reloo-quick-cat-input"
                style="font-size:13px;line-height:20px;"
            />
            @error('quickName')
                <p style="margin:6px 0 0 0;font-size:12px;line-height:16px;color:#DC2626;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label
                for="quick-category-image-url"
                style="display:block;margin-bottom:8px;font-size:12px;line-height:16px;font-weight:500;color:#525252;"
            >
                URL foto
            </label>
            <input
                id="quick-category-image-url"
                type="url"
                wire:model="quickImageUrl"
                placeholder="https://images.unsplash.com/..."
                class="reloo-quick-cat-input reloo-mono"
                style="font-family:'Geist Mono',monospace;font-size:12px;line-height:20px;"
            />
            @error('quickImageUrl')
                <p style="margin:6px 0 0 0;font-size:12px;line-height:16px;color:#DC2626;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button
                type="submit"
                class="reloo-btn-primary reloo-quick-cat-submit"
                wire:loading.attr="disabled"
                wire:target="createQuickCategory"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                    <path d="M5 12h14"/>
                    <path d="M12 5v14"/>
                </svg>
                <span>Tambah kategori</span>
            </button>
        </div>
    </form>
</section>
