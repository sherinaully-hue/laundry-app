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
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->decimal('weight', 7, 2);
            $table->enum('service_type', ['regular', 'express']);
            $table->text('notes')->nullable();
            $table->enum('category', ['ordinary', 'stain', 'color_bleed'])->default('ordinary');
            $table->string('care_instructions', 500)->nullable();
            $table->boolean('is_paid')->default(false);
            $table->enum('status', ['received', 'washing', 'ironing', 'ready', 'picked_up', 'cancelled'])->default('received');
            $table->timestamps();

            $table->index(['status', 'is_paid', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
