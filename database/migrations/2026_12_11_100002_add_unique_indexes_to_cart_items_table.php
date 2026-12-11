<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->deduplicate('user_id');
        $this->deduplicate('session_id');

        Schema::table('cart_items', function (Blueprint $table) {
            $table->unique(['user_id', 'product_id'], 'cart_items_user_product_unique');
            $table->unique(['session_id', 'product_id'], 'cart_items_session_product_unique');
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('cart_items_user_product_unique');
            $table->dropUnique('cart_items_session_product_unique');
        });
    }

    private function deduplicate(string $ownerColumn): void
    {
        $duplicates = DB::table('cart_items')
            ->select($ownerColumn, 'product_id')
            ->whereNotNull($ownerColumn)
            ->groupBy($ownerColumn, 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $rows = DB::table('cart_items')
                ->where($ownerColumn, $duplicate->{$ownerColumn})
                ->where('product_id', $duplicate->product_id)
                ->orderBy('id')
                ->get();

            $keeper = $rows->first();
            if (! $keeper) {
                continue;
            }

            $totalQty = (int) $rows->sum('quantity');
            $otherIds = $rows->skip(1)->pluck('id')->all();

            DB::table('cart_items')->where('id', $keeper->id)->update(['quantity' => $totalQty]);
            if ($otherIds !== []) {
                DB::table('cart_items')->whereIn('id', $otherIds)->delete();
            }
        }
    }
};
