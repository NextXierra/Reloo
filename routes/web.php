<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SitemapController;
use App\Livewire\AddressBookPage;
use App\Livewire\CartPage;
use App\Livewire\CatalogPage;
use App\Livewire\CheckoutPage;
use App\Livewire\CustomerDashboardPage;
use App\Livewire\HomePage;
use App\Livewire\MockControlPage;
use App\Livewire\OrderDetailPage;
use App\Livewire\OrderHistoryPage;
use App\Livewire\PaymentPage;
use App\Livewire\ProductDetailPage;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', HomePage::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/catalog', CatalogPage::class)->name('catalog');
Route::get('/products/{product:slug}', ProductDetailPage::class)->name('products.show');
Route::get('/cart', CartPage::class)->name('cart');
Route::get('/mock-control', MockControlPage::class)->name('mock.control');

Route::get('/dashboard', CustomerDashboardPage::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', CheckoutPage::class)->name('checkout');
    Route::get('/payment/{order}', PaymentPage::class)->name('payment.show');
    Route::get('/orders', OrderHistoryPage::class)->name('orders.index');
    Route::get('/orders/{order}', OrderDetailPage::class)->name('orders.show');
    Route::get('/orders/{order}/invoice', [InvoiceController::class, 'download'])->name('orders.invoice');

    Route::get('/profile', AddressBookPage::class)->name('profile');

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    Route::get('/settings/addresses', AddressBookPage::class)->name('settings.addresses');
});

require __DIR__.'/auth.php';
