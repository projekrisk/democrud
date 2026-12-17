<x-filament-panels::page>
    <style>
        .pos-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .pos-layout {
                grid-template-columns: 1.55fr 1fr;
            }
        }
        .pos-card {
            background: var(--fi-bg, #ffffff);
            border: 1px solid rgba(128, 128, 128, 0.2);
            border-radius: 0.75rem;
            padding: 1rem;
        }
        .dark .pos-card {
            background: rgb(24, 24, 27);
        }
        .pos-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
            gap: 0.75rem;
            max-height: 68vh;
            overflow-y: auto;
            padding-right: 0.25rem;
        }
        .pos-product-btn {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: left;
            padding: 0.75rem;
            border-radius: 0.65rem;
            border: 1px solid rgba(128, 128, 128, 0.22);
            background: transparent;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .pos-product-btn:hover:not(:disabled) {
            border-color: rgb(16, 185, 129);
            background: rgba(16, 185, 129, 0.06);
            transform: translateY(-1px);
        }
        .pos-product-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .pos-cat-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.85rem;
        }
        .pos-cat-pill {
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(128, 128, 128, 0.25);
            cursor: pointer;
            background: transparent;
        }
        .pos-cat-pill.active {
            background: rgb(16, 185, 129);
            color: #ffffff;
            border-color: rgb(16, 185, 129);
        }
        .pos-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(128, 128, 128, 0.3);
            background: transparent;
            font-size: 0.875rem;
        }
        .dark .pos-input {
            background: rgb(39, 39, 42);
            color: #f4f4f5;
        }
        .pos-cart-list {
            max-height: 34vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
            margin-bottom: 0.85rem;
        }
        .pos-cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.55rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(128, 128, 128, 0.18);
        }
        .pos-qty-btn {
            width: 1.7rem;
            height: 1.7rem;
            border-radius: 0.375rem;
            border: 1px solid rgba(128, 128, 128, 0.3);
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .pos-quick-cash {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: 0.4rem;
        }
        .pos-quick-btn {
            padding: 0.25rem 0.55rem;
            font-size: 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid rgba(128, 128, 128, 0.3);
            cursor: pointer;
        }
        .pos-quick-btn:hover {
            border-color: rgb(16, 185, 129);
            color: rgb(16, 185, 129);
        }
    </style>

    @if ($lastTransactionId)
        <div class="pos-card" style="border-color: rgb(16, 185, 129); background: rgba(16, 185, 129, 0.08); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
            <div>
                <div style="font-weight: 700; color: rgb(5, 150, 105);">
                    Transaksi {{ $lastInvoiceNumber }} Berhasil Disimpan!
                </div>
                <div style="font-size: 0.85rem; opacity: 0.85;">
                    Klik tombol di samping untuk mencetak struk belanja pelanggan.
                </div>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a
                    href="{{ route('struk.show', $lastTransactionId) }}"
                    target="_blank"
                    class="fi-btn fi-color-primary fi-size-md"
                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; background: rgb(16, 185, 129); color: #fff; font-weight: 600; text-decoration: none;"
                >
                    Cetak Struk ({{ $lastInvoiceNumber }})
                </a>
                <button
                    type="button"
                    wire:click="$set('lastTransactionId', null)"
                    style="padding: 0.5rem 0.85rem; border-radius: 0.5rem; border: 1px solid rgba(128,128,128,0.35); cursor: pointer;"
                >
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <div class="pos-layout">
        {{-- Kolom Kiri: Daftar Produk --}}
        <div class="pos-card">
            <div style="margin-bottom: 0.75rem;">
                <input
                    type="text"
                    wire:model.live.debounce.250ms="search"
                    wire:keydown.enter="scanEnter"
                    placeholder="Cari nama produk, SKU, atau scan barcode (Enter)..."
                    class="pos-input"
                    autofocus
                />
            </div>

            <div class="pos-cat-pills">
                <button
                    type="button"
                    wire:click="selectCategory(null)"
                    class="pos-cat-pill {{ $selectedCategory === null ? 'active' : '' }}"
                >
                    Semua Kategori
                </button>
                @foreach ($this->categories as $category)
                    <button
                        type="button"
                        wire:click="selectCategory({{ $category->id }})"
                        class="pos-cat-pill {{ $selectedCategory === $category->id ? 'active' : '' }}"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            @if ($this->products->isEmpty())
                <div style="padding: 2.5rem 1rem; text-align: center; opacity: 0.65;">
                    Produk tidak ditemukan.
                </div>
            @else
                <div class="pos-products-grid">
                    @foreach ($this->products as $product)
                        <button
                            type="button"
                            wire:click="addToCart({{ $product->id }})"
                            @disabled($product->stock <= 0)
                            class="pos-product-btn"
                        >
                            <div>
                                @if ($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        style="width: 100%; height: 85px; object-fit: cover; border-radius: 0.45rem; margin-bottom: 0.45rem;"
                                    />
                                @endif
                                <div style="font-size: 0.72rem; opacity: 0.65;">
                                    {{ $product->category?->name ?? '-' }} • {{ $product->sku }}
                                </div>
                                <div style="font-weight: 600; font-size: 0.9rem; margin: 0.2rem 0 0.4rem;">
                                    {{ $product->name }}
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.25rem; margin-top: 0.35rem;">
                                <span style="font-weight: 700; color: rgb(16, 185, 129); font-size: 0.9rem;">
                                    {{ \App\Support\Rupiah::format($product->price) }}
                                </span>
                                <span style="font-size: 0.72rem; padding: 0.1rem 0.4rem; border-radius: 9999px; background: {{ $product->stock <= $product->min_stock ? 'rgba(239,68,68,0.15)' : 'rgba(16,185,129,0.14)' }}; color: {{ $product->stock <= $product->min_stock ? 'rgb(220,38,38)' : 'rgb(5,150,105)' }};">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Keranjang & Pembayaran --}}
        <div class="pos-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                <h2 style="font-size: 1.05rem; font-weight: 700; margin: 0;">Keranjang Belanja</h2>
                @if (! empty($cart))
                    <button
                        type="button"
                        wire:click="clearCart"
                        style="font-size: 0.78rem; color: rgb(220, 38, 38); cursor: pointer; background: transparent; border: none;"
                    >
                        Kosongkan
                    </button>
                @endif
            </div>

            {{-- Pilih Pelanggan --}}
            <div style="margin-bottom: 0.75rem;">
                <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.25rem;">Pelanggan</label>
                <select wire:model="customerId" class="pos-input">
                    <option value="">Pelanggan Umum</option>
                    @foreach ($this->customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} {{ $customer->phone ? "({$customer->phone})" : '' }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Item Keranjang --}}
            @if (empty($cart))
                <div style="padding: 2rem 1rem; text-align: center; opacity: 0.6; border: 1px dashed rgba(128,128,128,0.3); border-radius: 0.5rem; margin-bottom: 0.85rem;">
                    Belum ada produk di keranjang.<br>
                    <small>Klik produk di sebelah kiri untuk menambahkan.</small>
                </div>
            @else
                <div class="pos-cart-list">
                    @foreach ($cart as $productId => $item)
                        <div class="pos-cart-item" wire:key="cart-item-{{ $productId }}">
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 600; font-size: 0.86rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $item['name'] }}
                                </div>
                                <div style="font-size: 0.75rem; opacity: 0.7;">
                                    {{ \App\Support\Rupiah::format($item['price']) }} × {{ $item['qty'] }} =
                                    <strong>{{ \App\Support\Rupiah::format($item['price'] * $item['qty']) }}</strong>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.3rem;">
                                <button type="button" wire:click="decrementQty({{ $productId }})" class="pos-qty-btn">-</button>
                                <input
                                    type="number"
                                    min="1"
                                    max="{{ $item['stock'] }}"
                                    value="{{ $item['qty'] }}"
                                    wire:change="updateQty({{ $productId }}, $event.target.value)"
                                    style="width: 2.7rem; text-align: center; padding: 0.2rem; border-radius: 0.35rem; border: 1px solid rgba(128,128,128,0.3); font-size: 0.82rem; background: transparent;"
                                />
                                <button type="button" wire:click="incrementQty({{ $productId }})" class="pos-qty-btn">+</button>
                                <button
                                    type="button"
                                    wire:click="removeFromCart({{ $productId }})"
                                    title="Hapus"
                                    style="margin-left: 0.15rem; color: rgb(220, 38, 38); cursor: pointer; background: transparent; border: none; font-weight: 700;"
                                >
                                    ×
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Diskon, PPN & Pembayaran --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-bottom: 0.75rem;">
                <div>
                    <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.25rem;">Diskon (Rp)</label>
                    <input type="number" min="0" step="500" wire:model.live.debounce.300ms="discount" class="pos-input" />
                </div>
                <div>
                    <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.25rem;">Metode Bayar</label>
                    <select wire:model.live="paymentMethod" class="pos-input">
                        @foreach (\App\Models\Transaction::PAYMENT_METHODS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                <label style="display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.82rem; cursor: pointer;">
                    <input type="checkbox" wire:model.live="useTax" />
                    <span>Terapkan PPN 11%</span>
                </label>
                <span style="font-size: 0.82rem; opacity: 0.75;">
                    {{ \App\Support\Rupiah::format($this->taxAmount) }}
                </span>
            </div>

            <div style="border-top: 1px solid rgba(128,128,128,0.2); padding-top: 0.75rem; margin-bottom: 0.75rem; display: flex; flex-direction: column; gap: 0.3rem; font-size: 0.88rem;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Subtotal</span>
                    <span>{{ \App\Support\Rupiah::format($this->subtotal) }}</span>
                </div>
                @if ($discount > 0)
                    <div style="display: flex; justify-content: space-between; color: rgb(220, 38, 38);">
                        <span>Diskon</span>
                        <span>- {{ \App\Support\Rupiah::format($discount) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; font-size: 1.15rem; font-weight: 800; margin-top: 0.2rem;">
                    <span>Total Bayar</span>
                    <span style="color: rgb(16, 185, 129);">{{ \App\Support\Rupiah::format($this->total) }}</span>
                </div>
            </div>

            @if ($paymentMethod === 'tunai')
                <div style="margin-bottom: 0.75rem;">
                    <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.25rem;">Uang Diterima (Rp)</label>
                    <input type="number" min="0" step="1000" wire:model.live.debounce.200ms="paidAmount" class="pos-input" />
                    <div class="pos-quick-cash">
                        <button type="button" wire:click="setExactCash" class="pos-quick-btn">Uang Pas</button>
                        <button type="button" wire:click="setQuickCash(10000)" class="pos-quick-btn">Rp 10rb</button>
                        <button type="button" wire:click="setQuickCash(20000)" class="pos-quick-btn">Rp 20rb</button>
                        <button type="button" wire:click="setQuickCash(50000)" class="pos-quick-btn">Rp 50rb</button>
                        <button type="button" wire:click="setQuickCash(100000)" class="pos-quick-btn">Rp 100rb</button>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 0.55rem; font-size: 0.92rem; font-weight: 700;">
                        <span>Kembalian</span>
                        <span style="color: rgb(59, 130, 246);">{{ \App\Support\Rupiah::format($this->changeAmount) }}</span>
                    </div>
                </div>
            @endif

            <div style="margin-bottom: 0.85rem;">
                <input
                    type="text"
                    wire:model="notes"
                    placeholder="Catatan transaksi (opsional)..."
                    class="pos-input"
                />
            </div>

            <button
                type="button"
                wire:click="checkout"
                wire:loading.attr="disabled"
                @disabled(empty($cart))
                style="width: 100%; padding: 0.75rem 1rem; border-radius: 0.6rem; border: none; background: rgb(16, 185, 129); color: #ffffff; font-weight: 700; font-size: 0.95rem; cursor: pointer; opacity: {{ empty($cart) ? '0.5' : '1' }};"
            >
                <span wire:loading.remove wire:target="checkout">Bayar & Simpan Transaksi</span>
                <span wire:loading wire:target="checkout">Memproses...</span>
            </button>
        </div>
    </div>
</x-filament-panels::page>
