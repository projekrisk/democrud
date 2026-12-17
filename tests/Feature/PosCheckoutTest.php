<?php

namespace Tests\Feature;

use App\Filament\Pages\KasirPos;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_kasir_can_access_pos_pages(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($kasir)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($kasir)
            ->get('/admin/kasir-pos')
            ->assertOk();

        $this->actingAs($kasir)
            ->get('/admin/products')
            ->assertOk();

        $this->actingAs($kasir)
            ->get('/admin/transactions')
            ->assertOk();
    }

    public function test_kasir_pos_checkout_creates_transaction_and_decrements_stock(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'MNM-TEST-01',
            'barcode' => '899000111222',
            'name' => 'Kopi Susu Test',
            'price' => 18000,
            'cost_price' => 9000,
            'stock' => 20,
            'min_stock' => 5,
            'unit' => 'gelas',
            'is_active' => true,
        ]);

        $this->actingAs($kasir);

        Livewire::test(KasirPos::class)
            ->call('addToCart', $product->id)
            ->call('incrementQty', $product->id)
            ->set('discount', 1000)
            ->set('paymentMethod', 'tunai')
            ->set('paidAmount', 50000)
            ->call('checkout')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertSame(18, $product->stock);

        $transaction = Transaction::query()->latest('id')->first();
        $this->assertNotNull($transaction);
        $this->assertSame('selesai', $transaction->status);
        $this->assertEquals(36000, (float) $transaction->subtotal);
        $this->assertEquals(1000, (float) $transaction->discount);
        $this->assertEquals(35000, (float) $transaction->total);
        $this->assertEquals(15000, (float) $transaction->change_amount);
        $this->assertCount(1, $transaction->items);

        $this->get(route('struk.show', $transaction))
            ->assertOk()
            ->assertSee($transaction->invoice_number)
            ->assertSee('Rp 35.000');
    }
}
