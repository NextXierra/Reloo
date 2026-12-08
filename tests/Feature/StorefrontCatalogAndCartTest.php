<?php

namespace Tests\Feature;

use App\Enums\ProductCondition;
use App\Livewire\CartPage;
use App\Livewire\CatalogPage;
use App\Livewire\ProductDetailPage;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontCatalogAndCartTest extends TestCase
{
    use RefreshDatabase;

    private Category $shoesCategory;

    private Category $bagsCategory;

    private Product $expensiveShoe;

    private Product $cheapBag;

    private Product $midShoe;

    private Product $inactiveProduct;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shoesCategory = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
            'description' => 'Sepatu pilihan.',
            'fallback_image_url' => 'https://example.com/cat-shoes.jpg',
        ]);

        $this->bagsCategory = Category::create([
            'name' => 'Tas',
            'slug' => 'tas',
            'description' => 'Tas preloved.',
            'fallback_image_url' => 'https://example.com/cat-bags.jpg',
        ]);

        $this->cheapBag = Product::create([
            'category_id' => $this->bagsCategory->id,
            'name' => 'Kanken Classic Ochre',
            'slug' => 'kanken-classic-ochre',
            'sku' => 'RLO-BAG-101',
            'condition' => ProductCondition::Good,
            'price' => 650000,
            'original_price' => 1300000,
            'weight_grams' => 600,
            'stock' => 2,
            'description' => 'Tas punggung terawat.',
            'is_active' => true,
            'fallback_image_urls' => ['https://example.com/bag-1.jpg'],
        ]);

        $this->midShoe = Product::create([
            'category_id' => $this->shoesCategory->id,
            'name' => 'Nike Air Max 270',
            'slug' => 'nike-air-max-270',
            'sku' => 'RLO-SHO-102',
            'condition' => ProductCondition::LikeNew,
            'price' => 1250000,
            'original_price' => 2500000,
            'weight_grams' => 1100,
            'stock' => 3,
            'description' => 'Sneakers Nike Air Max 270 dengan kondisi seperti baru.',
            'is_active' => true,
            'fallback_image_urls' => [
                'https://example.com/shoe-1.jpg',
                'https://example.com/shoe-2.jpg',
            ],
        ]);

        $this->expensiveShoe = Product::create([
            'category_id' => $this->shoesCategory->id,
            'name' => 'Red Wing Iron Ranger',
            'slug' => 'red-wing-iron-ranger',
            'sku' => 'RLO-SHO-103',
            'condition' => ProductCondition::New,
            'price' => 3200000,
            'original_price' => 5800000,
            'weight_grams' => 1800,
            'stock' => 2,
            'description' => 'Boots kulit legendaris baru.',
            'is_active' => true,
            'fallback_image_urls' => ['https://example.com/boot-1.jpg'],
        ]);

        $this->inactiveProduct = Product::create([
            'category_id' => $this->shoesCategory->id,
            'name' => 'Hidden Archive Shoe',
            'slug' => 'hidden-archive-shoe',
            'sku' => 'RLO-HID-999',
            'condition' => ProductCondition::Fair,
            'price' => 450000,
            'original_price' => 900000,
            'weight_grams' => 800,
            'stock' => 1,
            'description' => 'Produk tidak aktif.',
            'is_active' => false,
            'fallback_image_urls' => ['https://example.com/hidden.jpg'],
        ]);
    }

    public function test_home_and_catalog_pages_render_active_products_categories_and_grade_seal(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sepatu')
            ->assertSee('Tas')
            ->assertSee('Nike Air Max 270')
            ->assertSee('Kanken Classic Ochre')
            ->assertSee(ProductCondition::LikeNew->getLabel())
            ->assertDontSee('Hidden Archive Shoe');

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Sepatu')
            ->assertSee('Tas')
            ->assertSee('Nike Air Max 270')
            ->assertSee('Red Wing Iron Ranger')
            ->assertSee(ProductCondition::New->getLabel())
            ->assertDontSee('Hidden Archive Shoe');
    }

    public function test_catalog_page_livewire_search_filters_and_price_sorting_work(): void
    {
        Livewire::test(CatalogPage::class)
            ->set('search', 'RLO-SHO-102')
            ->assertSee('Nike Air Max 270')
            ->assertDontSee('Kanken Classic Ochre')
            ->assertDontSee('Red Wing Iron Ranger')
            ->set('search', '')
            ->set('category', 'tas')
            ->assertSee('Kanken Classic Ochre')
            ->assertDontSee('Nike Air Max 270')
            ->set('category', '')
            ->set('condition', ProductCondition::New->value)
            ->assertSee('Red Wing Iron Ranger')
            ->assertDontSee('Nike Air Max 270')
            ->call('resetFilters')
            ->set('sort', 'price_asc')
            ->assertSeeInOrder([
                'Kanken Classic Ochre',
                'Nike Air Max 270',
                'Red Wing Iron Ranger',
            ])
            ->set('sort', 'price_desc')
            ->assertSeeInOrder([
                'Red Wing Iron Ranger',
                'Nike Air Max 270',
                'Kanken Classic Ochre',
            ])
            ->set('minPrice', '1000000')
            ->set('maxPrice', '2000000')
            ->call('applyFilters')
            ->assertSee('Nike Air Max 270')
            ->assertDontSee('Kanken Classic Ochre')
            ->assertDontSee('Red Wing Iron Ranger');
    }

    public function test_product_detail_page_renders_gallery_grade_seal_savings_and_adds_to_cart(): void
    {
        $this->get(route('products.show', $this->inactiveProduct))
            ->assertNotFound();

        $this->get(route('products.show', $this->midShoe))
            ->assertOk()
            ->assertSee('Nike Air Max 270')
            ->assertSee(ProductCondition::LikeNew->getLabel())
            ->assertSee(ProductCondition::LikeNew->conditionNote())
            ->assertSee('Hemat 50%')
            ->assertSee('https://example.com/shoe-1.jpg')
            ->assertSee('https://example.com/shoe-2.jpg');

        Livewire::test(ProductDetailPage::class, ['product' => $this->midShoe])
            ->call('selectImage', 1)
            ->assertSet('activeImageIndex', 1)
            ->call('incrementQty')
            ->assertSet('quantity', 2)
            ->call('addToCart')
            ->assertDispatched('cart-updated')
            ->assertSet('feedback', 'Produk ditambahkan ke keranjang belanja');

        $guestCartId = session(CartService::SESSION_KEY);
        $this->assertNotEmpty($guestCartId);
        $this->assertDatabaseHas('cart_items', [
            'session_id' => $guestCartId,
            'product_id' => $this->midShoe->id,
            'quantity' => 2,
        ]);

        Livewire::test(ProductDetailPage::class, ['product' => $this->cheapBag])
            ->call('buyNow')
            ->assertDispatched('cart-updated')
            ->assertRedirect(route('checkout'));
    }

    public function test_cart_page_increment_decrement_remove_clear_and_stock_cap(): void
    {
        $cart = app(CartService::class);
        $bagItem = $cart->add($this->cheapBag, 1);
        $shoeItem = $cart->add($this->midShoe, 1);

        Livewire::test(CartPage::class)
            ->assertSee('Kanken Classic Ochre')
            ->assertSee('Nike Air Max 270')
            ->call('increment', $bagItem->id)
            ->assertDispatched('cart-updated')
            ->assertSet('errorMessage', null);

        $this->assertSame(2, $bagItem->fresh()->quantity);

        // Stock for cheapBag is 2, so incrementing again must enforce stock cap
        Livewire::test(CartPage::class)
            ->call('increment', $bagItem->id)
            ->assertSet('errorMessage', 'Stok tersedia hanya 2 unit');

        $this->assertSame(2, $bagItem->fresh()->quantity);

        // Decrement back to 1, then remove shoeItem, then clear remaining cart
        Livewire::test(CartPage::class)
            ->call('decrement', $bagItem->id)
            ->assertDispatched('cart-updated');

        $this->assertSame(1, $bagItem->fresh()->quantity);

        Livewire::test(CartPage::class)
            ->call('removeItem', $shoeItem->id)
            ->assertDispatched('cart-updated');

        $this->assertNull(CartItem::find($shoeItem->id));
        $this->assertNotNull(CartItem::find($bagItem->id));

        Livewire::test(CartPage::class)
            ->call('clearCart')
            ->assertDispatched('cart-updated')
            ->assertSee('Keranjang belanja masih kosong');

        $this->assertSame(0, CartItem::count());
    }
}
