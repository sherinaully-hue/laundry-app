<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('price_per_kg')->default(15000);
            $table->unsignedBigInteger('total_price')->default(0);
        });

        DB::table('orders')->select('id', 'weight')->orderBy('id')->get()->each(function ($order) {
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['total_price' => (int) round((float) $order->weight * 15000)]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['price_per_kg', 'total_price']);
        });
    }
};
