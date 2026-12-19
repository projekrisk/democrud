<x-filament-panels::page>
    <div class="kasir-pos-root">
        <style>
            .kasir-pos-root {
                --pos-surface: #ffffff;
                --pos-surface-muted: #f9fafb;
                --pos-border: #e5e7eb;
                --pos-text: #111827;
                --pos-text-muted: #6b7280;
                --pos-accent: #10b981;
                --pos-accent-dark: #059669;
                --pos-danger: #ef4444;
                color: var(--pos-text);
            }
            .dark .kasir-pos-root {
                --pos-surface: #18181b;
                --pos-surface-muted: #27272a;
                --pos-border: rgba(255, 255, 255, 0.12);
                --pos-text: #f4f4f5;
                --pos-text-muted: #a1a1aa;
            }
            .pos-success-banner {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0.9rem 1.1rem;
                margin-bottom: 1rem;
                border-radius: 0.75rem;
                border: 1px solid var(--pos-accent);
                background: rgba(16, 185, 129, 0.1);
            }
            .pos-layout {
                display: grid;
                grid-template-columns: 1fr;
                gap: 1.25rem;
                align-items: start;
            }
            @media (min-width: 1024px) {
                .pos-layout {
                    grid-template-columns: minmax(0, 1fr) 410px;
                }
                .pos-cart-sticky {
                    position: sticky;
                    top: 5rem;
                }
            }
            .pos-card {
                background: var(--pos-surface);
                border: 1px solid var(--pos-border);
                border-radius: 0.85rem;
                padding: 1.1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }
            .pos-search-wrap {
                position: relative;
                margin-bottom: 0.85rem;
            }
            .pos-search-icon {
                position: absolute;
                left: 0.8rem;
                top: 50%;
                transform: translateY(-50%);
                width: 1.1rem;
                height: 1.1rem;
                color: var(--pos-text-muted);
                pointer-events: none;
            }
            .pos-input {
                width: 100%;
                height: 2.45rem;
                padding: 0.45rem 0.75rem;
                border-radius: 0.55rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface);
                color: var(--pos-text);
                font-size: 0.875rem;
                outline: none;
                transition: border-color 0.15s ease, box-shadow 0.15s ease;
            }
            .pos-input:focus {
                border-color: var(--pos-accent);
                box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
            }
            .pos-input-search {
                padding-left: 2.35rem;
                height: 2.65rem;
            }
            .pos-cat-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 0.45rem;
                margin-bottom: 1rem;
            }
            .pos-cat-pill {
                padding: 0.38rem 0.85rem;
                border-radius: 9999px;
                font-size: 0.8rem;
                font-weight: 600;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface-muted);
                color: var(--pos-text);
                cursor: pointer;
                transition: all 0.15s ease;
            }
            .pos-cat-pill:hover {
                border-color: var(--pos-accent);
            }
            .pos-cat-pill.active {
                background: var(--pos-accent);
                color: #ffffff;
                border-color: var(--pos-accent);
            }
            .pos-products-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(168px, 1fr));
                gap: 0.8rem;
                max-height: 70vh;
                overflow-y: auto;
                padding: 0.15rem 0.25rem 0.25rem 0.15rem;
            }
            .pos-product-btn {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                text-align: left;
                padding: 0.65rem;
                border-radius: 0.75rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface);
                color: var(--pos-text);
                cursor: pointer;
                min-height: 175px;
                transition: all 0.15s ease;
            }
            .pos-product-btn:hover:not(:disabled) {
                border-color: var(--pos-accent);
                box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12);
                transform: translateY(-2px);
            }
            .pos-product-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
            .pos-product-thumb {
                width: 100%;
                height: 82px;
                border-radius: 0.5rem;
                overflow: hidden;
                margin-bottom: 0.55rem;
                background: var(--pos-surface-muted);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--pos-text-muted);
            }
            .pos-product-thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .pos-product-title {
                font-weight: 600;
                font-size: 0.875rem;
                line-height: 1.3;
                margin: 0.2rem 0 0.45rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .pos-product-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.35rem;
                margin-top: auto;
                padding-top: 0.35rem;
                border-top: 1px dashed var(--pos-border);
            }
            .pos-stock-badge {
                font-size: 0.7rem;
                font-weight: 600;
                padding: 0.15rem 0.45rem;
                border-radius: 9999px;
                white-space: nowrap;
            }
            .pos-cart-list {
                max-height: 31vh;
                overflow-y: auto;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                margin-bottom: 0.9rem;
                padding-right: 0.15rem;
            }
            .pos-cart-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.6rem;
                padding: 0.6rem 0.7rem;
                border-radius: 0.6rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface-muted);
            }
            .pos-qty-group {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                flex-shrink: 0;
            }
            .pos-qty-btn {
                width: 1.75rem;
                height: 1.75rem;
                border-radius: 0.4rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface);
                color: var(--pos-text);
                font-weight: 700;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                transition: border-color 0.15s ease;
            }
            .pos-qty-btn:hover {
                border-color: var(--pos-accent);
                color: var(--pos-accent);
            }
            .pos-qty-input {
                width: 2.6rem;
                height: 1.75rem;
                text-align: center;
                border-radius: 0.4rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface);
                color: var(--pos-text);
                font-size: 0.82rem;
                font-weight: 600;
            }
            .pos-summary-box {
                background: var(--pos-surface-muted);
                border: 1px solid var(--pos-border);
                border-radius: 0.65rem;
                padding: 0.8rem;
                margin-bottom: 0.85rem;
                display: flex;
                flex-direction: column;
                gap: 0.35rem;
                font-size: 0.86rem;
            }
            .pos-quick-cash {
                display: flex;
                flex-wrap: wrap;
                gap: 0.4rem;
                margin-top: 0.45rem;
            }
            .pos-quick-btn {
                padding: 0.3rem 0.6rem;
                font-size: 0.76rem;
                font-weight: 600;
                border-radius: 0.45rem;
                border: 1px solid var(--pos-border);
                background: var(--pos-surface-muted);
                color: var(--pos-text);
                cursor: pointer;
                transition: all 0.15s ease;
            }
            .pos-quick-btn:hover {
                border-color: var(--pos-accent);
                color: var(--pos-accent);
            }
            .pos-checkout-btn {
                width: 100%;
                padding: 0.82rem 1rem;
                border-radius: 0.65rem;
                border: none;
                background: var(--pos-accent);
                color: #ffffff;
                font-weight: 700;
                font-size: 0.95rem;
                cursor: pointer;
                transition: background 0.15s ease;
            }
            .pos-checkout-btn:hover:not(:disabled) {
                background: var(--pos-accent-dark);
            }
            .pos-checkout-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
        </style>

        @if ($lastTransactionId)
            <div class="pos-success-banner">
                <div>
                    <div style="font-weight: 700; color: var(--pos-accent-dark); font-size: 0.95rem;">
                        Transaksi {{ $lastInvoiceNumber }} Berhasil Disimpan!
                    </div>
                    <div style="font-size: 0.82rem; color: var(--pos-text-muted);">
                        Klik tombol di samping untuk mencetak struk belanja pelanggan.
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <a
                        href="{{ route('struk.show', $lastTransactionId) }}"
                        target="_blank"
                        style="padding: 0.5rem 1rem; border-radius: 0.55rem; background: var(--pos-accent); color: #fff; font-weight: 600; font-size: 0.85rem; text-decoration: none;"
                    >
                        Cetak Struk ({{ $lastInvoiceNumber }})
                    </a>
                    <button
                        type="button"
                        wire:click="$set('lastTransactionId', null)"
                        class="pos-quick-btn"
                        style="padding: 0.5rem 0.85rem;"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        @endif

        <div class="pos-layout">
            {{-- Kolom Kiri: Katalog Produk --}}
            <div class="pos-card">
                <div class="pos-search-wrap">
                    <svg class="pos-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        wire:model.live.debounce.250ms="search"
                        wire:keydown.enter="scanEnter"
                        placeholder="Cari nama produk, SKU, atau scan barcode (tekan Enter)..."
                        class="pos-input pos-input-search"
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
                    <div style="padding: 3rem 1rem; text-align: center; color: var(--pos-text-muted);">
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
                                <div style="width: 100%;">
                                    <div class="pos-product-thumb">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" />
                                        @else
                                            <svg style="width: 2rem; height: 2rem; opacity: 0.45;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.7rem; color: var(--pos-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $product->category?->name ?? '-' }} • {{ $product->sku }}
                                    </div>
                                    <div class="pos-product-title">
                                        {{ $product->name }}
                                    </div>
                                </div>

                                <div class="pos-product-footer">
                                    <span style="font-weight: 700; color: var(--pos-accent); font-size: 0.88rem;">
                                        {{ \App\Support\Rupiah::format($product->price) }}
                                    </span>
                                    <span
                                        class="pos-stock-badge"
                                        style="background: {{ $product->stock <= $product->min_stock ? 'rgba(239,68,68,0.14)' : 'rgba(16,185,129,0.14)' }}; color: {{ $product->stock <= $product->min_stock ? 'var(--pos-danger)' : 'var(--pos-accent-dark)' }};"
                                    >
                                        {{ $product->stock > 0 ? "{$product->stock} {$product->unit}" : 'Habis' }}
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Keranjang & Pembayaran --}}
            <div class="pos-card pos-cart-sticky">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem; padding-bottom: 0.65rem; border-bottom: 1px solid var(--pos-border);">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <h2 style="font-size: 1.05rem; font-weight: 700; margin: 0;">Keranjang Belanja</h2>
                        @if (! empty($cart))
                            <span style="font-size: 0.72rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 9999px; background: rgba(16,185,129,0.15); color: var(--pos-accent-dark);">
                                {{ collect($cart)->sum('qty') }} item
                            </span>
                        @endif
                    </div>
                    @if (! empty($cart))
                        <button
                            type="button"
                            wire:click="clearCart"
                            style="font-size: 0.78rem; font-weight: 600; color: var(--pos-danger); cursor: pointer; background: transparent; border: none;"
                        >
                            Kosongkan
                        </button>
                    @endif
                </div>

                {{-- Pilih Pelanggan --}}
                <div style="margin-bottom: 0.8rem;">
                    <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--pos-text-muted);">
                        Pelanggan
                    </label>
                    <select wire:model="customerId" class="pos-input">
                        <option value="">Pelanggan Umum</option>
                        @foreach ($this->customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} {{ $customer->phone ? "({$customer->phone})" : '' }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Daftar Item Keranjang --}}
                @if (empty($cart))
                    <div style="padding: 2rem 1rem; text-align: center; color: var(--pos-text-muted); border: 1px dashed var(--pos-border); border-radius: 0.6rem; margin-bottom: 0.9rem; font-size: 0.85rem;">
                        Belum ada produk di keranjang.<br>
                        <small>Klik produk di sebelah kiri untuk menambahkan.</small>
                    </div>
                @else
                    <div class="pos-cart-list">
                        @foreach ($cart as $productId => $item)
                            <div class="pos-cart-item" wire:key="cart-item-{{ $productId }}">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $item['name'] }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--pos-text-muted); margin-top: 0.1rem;">
                                        {{ \App\Support\Rupiah::format($item['price']) }} × {{ $item['qty'] }} =
                                        <strong style="color: var(--pos-text);">{{ \App\Support\Rupiah::format($item['price'] * $item['qty']) }}</strong>
                                    </div>
                                </div>
                                <div class="pos-qty-group">
                                    <button type="button" wire:click="decrementQty({{ $productId }})" class="pos-qty-btn">-</button>
                                    <input
                                        type="number"
                                        min="1"
                                        max="{{ $item['stock'] }}"
                                        value="{{ $item['qty'] }}"
                                        wire:change="updateQty({{ $productId }}, $event.target.value)"
                                        class="pos-qty-input"
                                    />
                                    <button type="button" wire:click="incrementQty({{ $productId }})" class="pos-qty-btn">+</button>
                                    <button
                                        type="button"
                                        wire:click="removeFromCart({{ $productId }})"
                                        title="Hapus"
                                        style="margin-left: 0.2rem; color: var(--pos-danger); cursor: pointer; background: transparent; border: none; font-size: 1.05rem; font-weight: 700; line-height: 1;"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Diskon & Metode Pembayaran --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-bottom: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--pos-text-muted);">
                            Diskon (Rp)
                        </label>
                        <input type="number" min="0" step="500" wire:model.live.debounce.300ms="discount" class="pos-input" />
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--pos-text-muted);">
                            Metode Bayar
                        </label>
                        <select wire:model.live="paymentMethod" class="pos-input">
                            @foreach (\App\Models\Transaction::PAYMENT_METHODS as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Ringkasan Total --}}
                <div class="pos-summary-box">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <label style="display: inline-flex; align-items: center; gap: 0.45rem; cursor: pointer; font-size: 0.82rem;">
                            <input type="checkbox" wire:model.live="useTax" style="accent-color: var(--pos-accent);" />
                            <span>Terapkan PPN 11%</span>
                        </label>
                        <span style="color: var(--pos-text-muted);">{{ \App\Support\Rupiah::format($this->taxAmount) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: var(--pos-text-muted);">
                        <span>Subtotal</span>
                        <span>{{ \App\Support\Rupiah::format($this->subtotal) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div style="display: flex; justify-content: space-between; color: var(--pos-danger);">
                            <span>Diskon</span>
                            <span>- {{ \App\Support\Rupiah::format($discount) }}</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; font-size: 1.15rem; font-weight: 800; padding-top: 0.4rem; margin-top: 0.2rem; border-top: 1px dashed var(--pos-border);">
                        <span>Total Bayar</span>
                        <span style="color: var(--pos-accent);">{{ \App\Support\Rupiah::format($this->total) }}</span>
                    </div>
                </div>

                {{-- Uang Diterima & Kembalian --}}
                @if ($paymentMethod === 'tunai')
                    <div style="margin-bottom: 0.8rem;">
                        <label style="display: block; font-size: 0.78rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--pos-text-muted);">
                            Uang Diterima (Rp)
                        </label>
                        <input type="number" min="0" step="1000" wire:model.live.debounce.200ms="paidAmount" class="pos-input" />
                        <div class="pos-quick-cash">
                            <button type="button" wire:click="setExactCash" class="pos-quick-btn">Uang Pas</button>
                            <button type="button" wire:click="setQuickCash(10000)" class="pos-quick-btn">Rp 10rb</button>
                            <button type="button" wire:click="setQuickCash(20000)" class="pos-quick-btn">Rp 20rb</button>
                            <button type="button" wire:click="setQuickCash(50000)" class="pos-quick-btn">Rp 50rb</button>
                            <button type="button" wire:click="setQuickCash(100000)" class="pos-quick-btn">Rp 100rb</button>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.6rem; padding: 0.5rem 0.7rem; border-radius: 0.5rem; background: rgba(59, 130, 246, 0.08); font-size: 0.9rem; font-weight: 700;">
                            <span>Kembalian</span>
                            <span style="color: #2563eb;">{{ \App\Support\Rupiah::format($this->changeAmount) }}</span>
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
                    class="pos-checkout-btn"
                >
                    <span wire:loading.remove wire:target="checkout">Bayar & Simpan Transaksi</span>
                    <span wire:loading wire:target="checkout">Memproses Transaksi...</span>
                </button>
            </div>
        </div>
    </div>
</x-filament-panels::page>
