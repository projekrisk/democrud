<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Support\Rupiah;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use UnitEnum;

class KasirPos extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $navigationLabel = 'Kasir POS';

    protected static ?string $title = 'Kasir Point of Sales';

    protected static string|UnitEnum|null $navigationGroup = 'Kasir & Transaksi';

    protected static ?int $navigationSort = 1;

    protected Width|string|null $maxContentWidth = Width::Full;

    protected string $view = 'filament.pages.kasir-pos';

    public string $search = '';

    public ?int $selectedCategory = null;

    /** @var array<int, array{product_id: int, name: string, sku: string, price: float, unit: string, stock: int, qty: int}> */
    public array $cart = [];

    public ?int $customerId = null;

    public float $discount = 0;

    public bool $useTax = false;

    public string $paymentMethod = 'tunai';

    public float $paidAmount = 0;

    public string $notes = '';

    public ?int $lastTransactionId = null;

    public ?string $lastInvoiceNumber = null;

    #[Computed]
    public function categories(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function products(): Collection
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($this->selectedCategory, fn ($q) => $q->where('category_id', $this->selectedCategory))
            ->when(trim($this->search) !== '', function ($q): void {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('barcode', 'like', $term);
                });
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function customers(): Collection
    {
        return Customer::query()->orderBy('name')->get();
    }

    #[Computed]
    public function subtotal(): float
    {
        return collect($this->cart)->sum(fn (array $item): float => $item['price'] * $item['qty']);
    }

    #[Computed]
    public function taxAmount(): float
    {
        if (! $this->useTax) {
            return 0;
        }

        $afterDiscount = max(0, $this->subtotal - max(0, $this->discount));

        return round($afterDiscount * 0.11, 0);
    }

    #[Computed]
    public function total(): float
    {
        return max(0, $this->subtotal - max(0, $this->discount) + $this->taxAmount);
    }

    #[Computed]
    public function changeAmount(): float
    {
        if ($this->paymentMethod !== 'tunai') {
            return 0;
        }

        return max(0, $this->paidAmount - $this->total);
    }

    public function selectCategory(?int $categoryId): void
    {
        $this->selectedCategory = $categoryId;
    }

    public function scanEnter(): void
    {
        $term = trim($this->search);
        if ($term === '') {
            return;
        }

        $exactProduct = Product::query()
            ->where('is_active', true)
            ->where(function ($q) use ($term): void {
                $q->where('barcode', $term)->orWhere('sku', $term);
            })
            ->first();

        if ($exactProduct) {
            $this->addToCart($exactProduct->id);
            $this->search = '';
        }
    }

    public function addToCart(int $productId): void
    {
        $product = Product::query()->where('is_active', true)->find($productId);

        if (! $product) {
            return;
        }

        if ($product->stock <= 0) {
            Notification::make()
                ->title("Stok {$product->name} habis!")
                ->danger()
                ->send();

            return;
        }

        $currentQty = $this->cart[$productId]['qty'] ?? 0;

        if ($currentQty + 1 > $product->stock) {
            Notification::make()
                ->title("Stok {$product->name} hanya tersisa {$product->stock} {$product->unit}.")
                ->warning()
                ->send();

            return;
        }

        $this->cart[$productId] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => (float) $product->price,
            'unit' => $product->unit,
            'stock' => $product->stock,
            'qty' => $currentQty + 1,
        ];

        $this->lastTransactionId = null;
    }

    public function incrementQty(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        $item = $this->cart[$productId];
        if ($item['qty'] + 1 > $item['stock']) {
            Notification::make()
                ->title("Stok {$item['name']} tidak mencukupi (maks {$item['stock']}).")
                ->warning()
                ->send();

            return;
        }

        $this->cart[$productId]['qty']++;
    }

    public function decrementQty(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        if ($this->cart[$productId]['qty'] <= 1) {
            unset($this->cart[$productId]);

            return;
        }

        $this->cart[$productId]['qty']--;
    }

    public function updateQty(int $productId, mixed $qty): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        $qty = (int) $qty;
        if ($qty <= 0) {
            unset($this->cart[$productId]);

            return;
        }

        $maxStock = $this->cart[$productId]['stock'];
        if ($qty > $maxStock) {
            $qty = $maxStock;
            Notification::make()
                ->title("Jumlah disesuaikan ke stok tersedia ({$maxStock}).")
                ->warning()
                ->send();
        }

        $this->cart[$productId]['qty'] = $qty;
    }

    public function removeFromCart(int $productId): void
    {
        unset($this->cart[$productId]);
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->discount = 0;
        $this->paidAmount = 0;
        $this->notes = '';
        $this->customerId = null;
    }

    public function setExactCash(): void
    {
        $this->paidAmount = $this->total;
    }

    public function setQuickCash(float $amount): void
    {
        $this->paidAmount = $amount;
    }

    public function updatedPaymentMethod(string $value): void
    {
        if ($value !== 'tunai') {
            $this->paidAmount = $this->total;
        }
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('Keranjang masih kosong!')
                ->warning()
                ->send();

            return;
        }

        $total = $this->total;
        $paidAmount = $this->paymentMethod === 'tunai' ? $this->paidAmount : $total;

        if ($this->paymentMethod === 'tunai' && $paidAmount < $total) {
            Notification::make()
                ->title('Jumlah bayar kurang dari total belanja (' . Rupiah::format($total) . ').')
                ->danger()
                ->send();

            return;
        }

        try {
            $transaction = DB::transaction(function () use ($total, $paidAmount): Transaction {
                $subtotal = 0;
                $itemsPayload = [];

                foreach ($this->cart as $cartItem) {
                    $product = Product::query()
                        ->lockForUpdate()
                        ->findOrFail($cartItem['product_id']);

                    if ($product->stock < $cartItem['qty']) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi (sisa {$product->stock}).");
                    }

                    $lineSubtotal = (float) $product->price * $cartItem['qty'];
                    $subtotal += $lineSubtotal;

                    $itemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => (float) $product->price,
                        'quantity' => $cartItem['qty'],
                        'subtotal' => $lineSubtotal,
                    ];

                    $product->decrement('stock', $cartItem['qty']);
                }

                $discount = max(0, $this->discount);
                $tax = $this->useTax ? round(max(0, $subtotal - $discount) * 0.11, 0) : 0;
                $finalTotal = max(0, $subtotal - $discount + $tax);
                $change = $this->paymentMethod === 'tunai' ? max(0, $paidAmount - $finalTotal) : 0;

                $transaction = Transaction::create([
                    'invoice_number' => Transaction::generateInvoiceNumber(),
                    'user_id' => Auth::id(),
                    'customer_id' => $this->customerId,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $finalTotal,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $change,
                    'payment_method' => $this->paymentMethod,
                    'status' => 'selesai',
                    'notes' => $this->notes ?: null,
                ]);

                $transaction->items()->createMany($itemsPayload);

                return $transaction;
            });

            $this->lastTransactionId = $transaction->id;
            $this->lastInvoiceNumber = $transaction->invoice_number;
            $this->clearCart();

            Notification::make()
                ->title("Transaksi {$transaction->invoice_number} berhasil!")
                ->body('Total: ' . Rupiah::format($transaction->total) . ' | Kembalian: ' . Rupiah::format($transaction->change_amount))
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal memproses transaksi')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
