<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->index()->constrained()->cascadeOnDelete();
            $table->string('status')->index();
            $table->bigInteger('subtotal');
            $table->bigInteger('shipping_cost');
            $table->bigInteger('total_amount');
            $table->json('shipping_address');
            $table->text('customer_note')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
