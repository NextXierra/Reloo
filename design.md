# Design System Contract: Reloo Unslop Production Specification

**Direction**: Curated verified preloved marketplace (shoes, mechanical watches, bags, electronics, apparel) with 10-point physical inspection before dispatch.  
**Character**: Tactile, collector-grade, unhurried. Warm daylight consignment atelier for Storefront and Auth; quiet, sharp Graphite studio for Admin operations.  
**Signature**: Reloo Curation Grade Seal (`6px` semantic dot + `Geist Mono` `11px` score, such as `Grade A · 9.5/10`).

---

## 1. Dual Color Ramps & Tokens

### 1.1 Warm Linen Ramp (Storefront & Auth)
| Token | Hex | Role |
|---|---|---|
| `--warm-bg` | `#F7F4EE` | Page background canvas |
| `--warm-card` | `#FDFBF7` | Archival card, footer, header search input, cart/user buttons |
| `--warm-raised` | `#EFE9DF` | Inputs, secondary buttons, price surface, subtle containers |
| `--warm-hairline` | `#E6E0D6` | Default `1px` borders and section dividers |
| `--warm-hairline-strong` | `#D5CEC2` | Unchecked radio/checkbox border, keycap border, QR mat border, breadcrumb `/` |
| `--warm-ink` | `#1F1B16` | Primary text, primary button fill (`#FFFFFF` text) |
| `--warm-ink2` | `#5E554A` | Secondary text, body copy, form labels, nav links |
| `--warm-muted` | `#7B7266` | Muted text, meta, hints, icons |
| `--warm-positive` | `#15803D` | Savings (`Hemat 43%`), stock availability, invoice verified stamp |
| `--warm-positive-bg` | `#ECF7F0` | `Utama` address tag background, invoice verification stamp background (border `#CFE5D5`, dashed `#15803D` on stamp) |
| `--warm-negative` | `#B91C1C` | Danger text and buttons (`Kosongkan`, `Hapus alamat`) |
| `--warm-negative-bg` | `#FDF0F0` | Danger button background (border `#EACACA`) |
| `--warm-amber` | `#A16207` | QRIS expiry text, Grade B+ dot |
| `--warm-amber-bg` | `#FDF6E7` | Pending payment tag background (border `#EAD7B0`) |

### 1.2 Graphite Neutral Ramp (Admin Studio & Shipping)
| Token | Hex | Role |
|---|---|---|
| `--graphite-sidebar` | `#0F0F10` | `256px` fixed left sidebar background |
| `--graphite-sidebar-raised` | `#1E1E21` | Active sidebar nav row and `Lihat toko publik` shortcut fill |
| `--graphite-sidebar-border` | `#232326` | Sidebar right border, header/footer dividers, active nav row stroke |
| `--graphite-sidebar-text` | `#EDEDED` | Active nav text/icon, user display name, store shortcut text |
| `--graphite-sidebar-muted` | `#85858B` | Inactive nav text/icon, section headers (`Katalog`, `Pesanan`), `Admin studio`, `Keluar` |
| `--graphite-bg` | `#FAFAFA` | Admin studio main canvas background |
| `--graphite-card` | `#FFFFFF` | Topbar, KPI cards, table cards, chart cards, form cards |
| `--graphite-raised` | `#F4F4F5` | Table headers, inputs, secondary buttons, delivery info box |
| `--graphite-hairline` | `#E5E5E7` | Default `1px` borders, horizontal chart gridlines |
| `--graphite-hairline-strong` | `#D4D4D8` | Chart baseline, secondary category progress fill, keycap border |
| `--graphite-bar-muted` | `#E4E4E7` | Past-month bars in revenue column chart |
| `--graphite-ink` | `#171717` | Primary text, primary buttons, chart value callout background, active filter/pagination pill |
| `--graphite-ink2` | `#525252` | Secondary text, form labels |
| `--graphite-muted` | `#737373` | Muted text, table headers, meta, hints, icons |
| `--graphite-positive` | `#16A34A` | KPI positive deltas, in-stock count (`> 1 unit`), Komerce AWB number |
| `--graphite-positive-bg` | `#ECFDF3` | Fulfillment order status tag background (border `#BBF7D0`) |
| `--graphite-negative` | `#DC2626` | Low stock count (`<= 1 unit`), delete trash icon, danger button text, cancel link |
| `--graphite-negative-bg` | `#FEF2F2` | Danger button background (border `#FECACA`) |
| `--graphite-amber` | `#B45309` | Komerce `Order dibuat` dot and text |
| `--graphite-amber-bg` | `#FFFBEB` | Komerce `Order dibuat` tag background (border `#FDE68A`) |

### 1.3 Brand Accent & Assets
- `--accent-primary`: `#5B21E6` (`>= 6.5:1` AA contrast on `#F7F4EE` and `#FFFFFF`). Used sparingly for active nav bars, checked radio/checkbox, active product thumbnail border (`1.5px`), selected checkout/address card border (`1.5px`), current-month revenue bar, #1 category progress bar, cart count `> 0`, auth text links, step numbers (`01`..`04`), and Grade A dot.
- `--accent-warm-soft`: `#EFEAFE` (border `#D7C9FA`) for checkout step badges.
- `--accent-graphite-soft`: `#F1ECFE` (border `#DDD6FE`) for Admin `Menunggu verifikasi` payment tag.
- **Brand & Editorial Assets**:
  - `public/images/unslop_hero_scene.png` (Full-bleed daylight still-life Hero Scene for `/`)
  - `public/images/brand/reloo-horizontal.png`, `reloo-horizontal-white.png`, `reloo-icon.png`

---

## 2. Signature Components

### 2.1 Reloo Curation Grade Seal (`Product::gradeMetaFor`)
| Condition | Grade Label | Dot Hex | Curator Note |
|---|---|---|---|
| `new` | `Grade S · 10/10` | `#15803D` | BNIB, tag dan boks asli lengkap |
| `like_new` | `Grade A · 9.5/10` | `#5B21E6` | Seperti baru, minim bekas pakai |
| `good` | `Grade B+ · 8.7/10` | `#A16207` | Bagus, patina pemakaian wajar |
| `fair` | `Grade B · 7.8/10` | `#7B7266` | Cukup, tanda pakai terukur jelas |

- Geometry: `6px` radius, `4px 8px` padding, `8px` gap, `1px` `#E6E0D6` border, `6px` dot + `Geist Mono` `11px` Medium `#1F1B16`.
- Translucent `#FDFBF7F2` (`rgba(253, 251, 247, 0.95)`) when overlaid on product photos (`onPhoto=true`); solid `#FDFBF7` when inline.

### 2.2 Quiet Semantic Status Dots (`Order::statusDotFor`, `OrderPayment::paymentStatusDotFor`)
Each renders a `6px` circle + `8px` gap + `Instrument Sans` `12px` Medium sentence-case label (`13px` in Order Detail), optionally inside a `6px`-radius `1px`-bordered tag for single summary badges.

- **Order (`status_dot`)**:
  - `pending_payment`: `Menunggu pembayaran` (dot `#B45309`, text `#92400E`)
  - `paid`: `Sudah dibayar` (dot `#16A34A`, text `#15803D`)
  - `processing`: `Diproses` (dot `#525252`, text `#525252`)
  - `shipped`: `Dalam pengiriman` (dot `#5B21E6`, text `#4C1D95`)
  - `completed`: `Selesai` (dot `#16A34A`, text `#15803D`)
  - `cancelled`: `Dibatalkan` (dot `#DC2626`, text `#B91C1C`)
- **Payment (`payment_status_dot`)**:
  - `pending`: `Belum dibayar` (dot `#B45309`, text `#92400E`)
  - `waiting_verification`: `Menunggu verifikasi` (dot `#5B21E6`, text `#4C1D95`)
  - `paid`: `Lunas` (dot `#16A34A`, text `#15803D`)
  - `expired`: `Kedaluwarsa` (dot `#DC2626`, text `#B91C1C`)
  - `failed`: `Gagal` (dot `#DC2626`, text `#B91C1C`)

---

## 3. Typography & Copy Rules

- **Display Serif**: `Instrument Serif` (weight `400`, normal style only) for Storefront and Auth display headlines, section titles, and card headings. Never used in Admin Studio chrome, labels, or buttons.
- **Interface Sans**: `Instrument Sans` (weights `400` Regular, `500` Medium, max `600` SemiBold; never `700`–`900`).
- **Tabular Mono**: `Geist Mono` (`font-variant-numeric: tabular-nums`) for prices, SKUs, order numbers (`INV/...`), counts, timestamps, weights, step numbers (`01`–`04`), Grade Seal text, chart ticks, and `/` keycap.
- **Copy Rules**:
  - Sentence case everywhere (no uppercase tracked labels, except standard acronyms like `SKU`, `QRIS`, `WIB`, `IDR`, `AWB`, `JNE`, `REG`).
  - Zero exclamation marks (`!`).
  - Zero trailing periods on headlines, subheads, labels, buttons, captions, or single-line notes.
  - Zero greeting headlines.
  - Indonesian Rupiah formatted as `Rp 1.250.000`; chart condensed format as `Rp 8,55 jt`.
  - No negative letter-spacing on text smaller than `16px`. No italic for emphasis.

---

## 4. Spacing, Radii, Icons & Motion

- **4px Grid**: `4, 8, 12, 16, 20, 24, 32, 40, 48, 64, 96`.
- **Nested Radii** (`inner = outer - padding`, minimum `4px`):
  - `16px`: Cards, sidebars/panels, invoice sheet
  - `12px`: Inner panels, address boxes, price surface, QR mat, proof wrapper, checkout subcards
  - `10px`: Segmented status filter container
  - `8px`: Card photos, inputs, buttons, pagination wrap, active nav rows
  - `6px`: Grade Seal, status tags, step badges, `24px` header avatar, active segmented tab, chart bars/callouts
  - `4px`: Keycap (`/`), checkboxes, mini thumbnails, pagination active cell
- **Borders**: `1px` solid hairline (`#E6E0D6` Warm / `#E5E5E7` Graphite); `1.5px` `#5B21E6` only on active selections; `1px dashed #15803D` on the invoice verification stamp.
- **Icons (`<x-unslop-icon>`)**: Unified Heroicons outline paths at `16px x 16px`, `1.5px` stroke, `round` linecap and linejoin.
- **Motion (`.u-transition`)**: `cubic-bezier(0.22, 1, 0.36, 1)`, `120–180ms` over `color`, `background-color`, `border-color`, `opacity`, and `transform` only. Never use `transition-all`, `animate-pulse`, `animate-ping`, or `hover:scale`.

---

## 5. Shell Architecture & Guardrails

- **Storefront Shell (`resources/views/layouts/store.blade.php`)**: `64px` Warm Linen header (`StoreHeader`: `Beranda`, `Katalog`, `Kategori` dropdown, `360px` search with `/` keycap, inline cart count, user/auth actions) and `#FDFBF7` 4-column `StoreFooter` with clean colophon.
- **Admin Studio Shell (`app/Modules/Admin/Views/layouts/admin.blade.php`)**: `256px` `#0F0F10` `AdminSidebar` (`Dashboard`, `Katalog` -> `Kategori produk`, `Produk`; `Pesanan` -> `Pesanan & resi`; `Lihat toko publik`), `64px` `#FFFFFF` `AdminTopbar` (`Instrument Sans` `18px` Medium title + `@yield('topbar_actions')`), and `#FAFAFA` fluid canvas (`2/3` `Omset bulanan` + `1/3` `Penjualan per kategori` on Dashboard).
- **Responsive Guardrails**: `html, body { overflow-x: clip; }`, `minmax(0, 1fr)` grid tracks, `white-space: nowrap` on interactive buttons and tabs, and minimum `44px` primary mobile tap targets.
