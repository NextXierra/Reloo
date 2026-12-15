<?php

namespace Tests\Feature;

use App\Enums\ProductCondition;
use App\Livewire\CartBadge;
use App\Livewire\CartPage;
use App\Livewire\CheckoutPage;
use App\Livewire\ProductDetailPage;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CartAndCheckoutStockConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private User $userA;

    private User $userB;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $this->category = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
        ]);

        $this->userA = User::factory()->create(['name' => 'Andi Pembeli']);
        $this->userA->assignRole('customer');

        $this->userB = User::factory()->create(['name' => 'Budi Pembeli']);
        $this->userB->assignRole('customer');
    }

    public function test_out_of_stock_product_cannot_be_added_to_cart_or_bought_now(): void
    {
        $soldOut = $this->makeProduct('New Balance 550', 'RLO-OOS-001', stock: 0);

        $this->actingAs($this->userA);

        try {
            app(CartService::class)->add($soldOut, 1);
            $this->fail('Expected RuntimeException when adding out-of-stock product.');
        } catch (RuntimeException $e) {
            $this->assertSame('Stok produk sudah habis', $e->getMessage());
        }

        Livewire::actingAs($this->userA)
            ->test(ProductDetailPage::class, ['product' => $soldOut])
            ->assertSee('Stok habis')
            ->call('addToCart')
            ->assertSet('errorMessage', 'Stok produk sudah habis');

        Livewire::actingAs($this->userA)
            ->test(ProductDetailPage::class, ['product' => $soldOut])
            ->call('buyNow')
            ->assertSet('errorMessage', 'Stok produk sudah habis')
            ->assertNoRedirect();

        $this->assertSame(0, CartItem::count());
    }

    public function test_item_in_another_users_cart_can_still_be_added_and_checked_out_by_other_user(): void
    {
        $product = $this->makeProduct('Salomon XT-6', 'RLO-CON-001', stock: 1);

        // User A puts the last unit into their cart (not checked out yet)
        $this->actingAs($this->userA);
        app(CartService::class)->add($product, 1);

        // User B can still add the same product to cart and check it out
        $this->actingAs($this->userB);
        app(CartService::class)->add($product, 1);

        $addressB = $this->makeAddress($this->userB);

        Livewire::actingAs($this->userB)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $addressB->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'qris')
            ->call('placeOrder')
            ->assertDispatched('cart-updated');

        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(1, Order::where('user_id', $this->userB->id)->count());
        $this->assertSame(0, CartItem::where('user_id', $this->userB->id)->count());

        // User A's cart item remains so they can be notified in their cart
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $this->userA->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_user_is_notified_in_cart_and_blocked_from_checkout_when_other_user_buys_item(): void
    {
        $soldProduct = $this->makeProduct('Asics Gel-Kayano 14', 'RLO-CON-002', stock: 1);
        $availableProduct = $this->makeProduct('Samba Classic', 'RLO-CON-003', stock: 2);

        // User A puts both items into cart
        $this->actingAs($this->userA);
        $cartA = app(CartService::class);
        $soldCartItem = $cartA->add($soldProduct, 1);
        $availableCartItem = $cartA->add($availableProduct, 1);

        // User B checks out soldProduct so stock becomes 0
        $this->actingAs($this->userB);
        app(CartService::class)->add($soldProduct, 1);
        $addressB = $this->makeAddress($this->userB);
        app(CheckoutService::class)->placeOrder(
            $this->userB,
            $addressB,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );

        $this->assertSame(0, $soldProduct->fresh()->stock);

        // Header CartBadge detects 1 issue in User A's cart
        Livewire::actingAs($this->userA)
            ->test(CartBadge::class)
            ->assertSet('count', 2)
            ->assertSet('issueCount', 1);

        // User A's CartPage shows out-of-stock notification and disables checkout link
        Livewire::actingAs($this->userA)
            ->test(CartPage::class)
            ->assertSee('1 barang di keranjang stoknya habis')
            ->assertSee('Stok habis')
            ->assertSee('Hapus barang habis')
            ->assertDontSeeHtml('href="'.route('checkout').'"');

        // Direct attempt to CheckoutPage shows alert and placeOrder fails cleanly without creating order
        $addressA = $this->makeAddress($this->userA);

        Livewire::actingAs($this->userA)
            ->test(CheckoutPage::class)
            ->assertSee('Ada barang dengan stok habis di keranjang')
            ->assertSee('Stok habis')
            ->set('selectedAddressId', $addressA->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'qris')
            ->call('placeOrder')
            ->assertSet('errorMessage', "Stok {$soldProduct->name} sudah habis");

        $this->assertSame(0, Order::where('user_id', $this->userA->id)->count());
        $this->assertSame(0, $soldProduct->fresh()->stock);

        // Removing unavailable items keeps availableProduct and re-enables checkout
        Livewire::actingAs($this->userA)
            ->test(CartPage::class)
            ->call('removeUnavailableItems')
            ->assertDispatched('cart-updated')
            ->assertDontSee('1 barang di keranjang stoknya habis')
            ->assertSee($availableProduct->name)
            ->assertSeeHtml('href="'.route('checkout').'"');

        $this->assertNull(CartItem::find($soldCartItem->id));
        $this->assertNotNull(CartItem::find($availableCartItem->id));

        // Now User A can successfully checkout remaining available item
        Livewire::actingAs($this->userA)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $addressA->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'qris')
            ->call('placeOrder')
            ->assertDispatched('cart-updated');

        $this->assertSame(1, Order::where('user_id', $this->userA->id)->count());
        $this->assertSame(1, $availableProduct->fresh()->stock);
    }

    public function test_checkout_page_can_remove_unavailable_items_and_continue_or_redirect_when_empty(): void
    {
        $soldProduct = $this->makeProduct('Converse Chuck 70', 'RLO-CON-004', stock: 1);

        $this->actingAs($this->userA);
        app(CartService::class)->add($soldProduct, 1);

        $this->actingAs($this->userB);
        app(CartService::class)->add($soldProduct, 1);
        app(CheckoutService::class)->placeOrder(
            $this->userB,
            $this->makeAddress($this->userB),
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );

        Livewire::actingAs($this->userA)
            ->test(CheckoutPage::class)
            ->call('removeUnavailableItems')
            ->assertDispatched('cart-updated')
            ->assertRedirect(route('cart'));

        $this->assertSame(0, CartItem::where('user_id', $this->userA->id)->count());
    }

    public function test_partial_stock_depletion_warns_user_and_allows_adjusting_quantity(): void
    {
        $product = $this->makeProduct('Adidas Gazelle', 'RLO-CON-005', stock: 3);

        // User A puts 3 units in cart
        $this->actingAs($this->userA);
        $cartItemA = app(CartService::class)->add($product, 3);

        // User B buys 2 units, leaving stock = 1
        $this->actingAs($this->userB);
        app(CartService::class)->add($product, 2);
        app(CheckoutService::class)->placeOrder(
            $this->userB,
            $this->makeAddress($this->userB),
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );

        $this->assertSame(1, $product->fresh()->stock);

        // User A sees stock shortage warning and cannot proceed to checkout
        Livewire::actingAs($this->userA)
            ->test(CartPage::class)
            ->assertSee('Stok beberapa barang berubah')
            ->assertSee('Stok tersisa 1 unit')
            ->assertSee('Sesuaikan ke 1 unit')
            ->assertDontSeeHtml('href="'.route('checkout').'"')
            ->call('adjustToStock', $cartItemA->id)
            ->assertDispatched('cart-updated')
            ->assertDontSee('Stok beberapa barang berubah')
            ->assertSeeHtml('href="'.route('checkout').'"');

        $this->assertSame(1, $cartItemA->fresh()->quantity);
    }

    public function test_guest_cart_preserves_sold_out_item_on_login_so_user_is_notified(): void
    {
        $product = $this->makeProduct('Vans Authentic', 'RLO-CON-006', stock: 1);

        // Guest adds item while stock = 1
        Livewire::test(ProductDetailPage::class, ['product' => $product])
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        // User B checks out the last unit before guest logs in
        $this->actingAs($this->userB);
        app(CartService::class)->add($product, 1);
        app(CheckoutService::class)->placeOrder(
            $this->userB,
            $this->makeAddress($this->userB),
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );
        auth()->logout();

        // Guest logs in as User A
        Volt::test('auth.login')
            ->set('email', $this->userA->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $this->userA->id,
            'session_id' => null,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        Livewire::actingAs($this->userA)
            ->test(CartPage::class)
            ->assertSee('1 barang di keranjang stoknya habis')
            ->assertSee($product->name)
            ->assertSee('Stok habis');
    }

    public function test_stale_product_detail_page_blocks_add_to_cart_after_another_user_checks_out(): void
    {
        $product = $this->makeProduct('Puma Suede Classic', 'RLO-CON-007', stock: 1);

        // User A opens ProductDetailPage while stock = 1
        $page = Livewire::actingAs($this->userA)
            ->test(ProductDetailPage::class, ['product' => $product])
            ->assertSee('Tersedia');

        // User B checks out the last unit in the meantime
        $this->actingAs($this->userB);
        app(CartService::class)->add($product, 1);
        app(CheckoutService::class)->placeOrder(
            $this->userB,
            $this->makeAddress($this->userB),
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );

        // User A clicks Add to Cart on the stale page
        $this->actingAs($this->userA);
        $page->call('addToCart')
            ->assertSet('errorMessage', 'Stok produk sudah habis')
            ->assertSee('Stok habis');

        $this->assertSame(0, CartItem::where('user_id', $this->userA->id)->count());
    }

    private function makeProduct(string $name, string $sku, int $stock): Product
    {
        return Product::create([
            'category_id' => $this->category->id,
            'name' => $name,
            'slug' => str($name.'-'.$sku)->slug()->toString(),
            'sku' => $sku,
            'condition' => ProductCondition::LikeNew,
            'price' => 850000,
            'original_price' => 1500000,
            'weight_grams' => 900,
            'stock' => $stock,
            'description' => 'Produk preloved terkurasi.',
            'is_active' => true,
        ]);
    }

    private function makeAddress(User $user): UserAddress
    {
        return UserAddress::create([
            'user_id' => $user->id,
            'recipient_name' => $user->name,
            'phone_number' => '081234567890',
            'address_line' => 'Jl. Sudirman Kav. 52',
            'district_name' => 'Kebayoran Baru',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'is_default' => true,
        ]);
    }
}
