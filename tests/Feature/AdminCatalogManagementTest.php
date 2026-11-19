<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);

        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
    }

    public function test_admin_can_upload_a_product_image_to_public_storage(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();
        $image = UploadedFile::fake()->image('product.jpg', 1200, 800);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Produk Upload Lokal',
            'sku' => 'RLO-UPLOAD-001',
            'condition' => 'good',
            'price' => 250000,
            'original_price' => 400000,
            'stock' => 2,
            'weight_grams' => 500,
            'description' => 'Produk untuk menguji upload gambar lokal.',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'RLO-UPLOAD-001')->firstOrFail();
        $productImage = $product->images()->firstOrFail();

        Storage::disk('public')->assertExists($productImage->image_path);
        $this->assertSame(Storage::disk('public')->url($productImage->image_path), $productImage->url);
    }

    public function test_new_product_image_becomes_primary_when_product_is_updated(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $product = Product::firstOrFail();
        $oldImage = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/old.jpg',
            'is_primary' => true,
            'order_index' => 0,
        ]);
        $image = UploadedFile::fake()->image('replacement.jpg');

        $response = $this->actingAs($admin)->post(route('admin.products.update', $product->id), [
            '_method' => 'PUT',
            'category_id' => $product->category_id,
            'name' => $product->name,
            'sku' => $product->sku,
            'condition' => $product->condition,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'stock' => $product->stock,
            'weight_grams' => $product->weight_grams,
            'description' => $product->description,
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertFalse((bool) $oldImage->fresh()->is_primary);
        $this->assertSame('products/'.$image->hashName(), $product->images()->where('is_primary', true)->firstOrFail()->image_path);
    }

    public function test_duplicate_category_name_is_rejected_on_create(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $categoryCount = Category::count();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Sepatu',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name' => 'Nama kategori sudah digunakan.']);
        $this->assertSame($categoryCount, Category::count());
    }

    public function test_case_insensitive_duplicate_category_name_is_rejected_on_create(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $categoryCount = Category::count();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'sepatu',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('name');
        $this->assertSame($categoryCount, Category::count());
    }

    public function test_duplicate_category_name_is_rejected_on_update(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::where('name', 'Tas')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
            'name' => 'Sepatu',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name' => 'Nama kategori sudah digunakan.']);
        $this->assertSame('Tas', $category->fresh()->name);
    }
}
