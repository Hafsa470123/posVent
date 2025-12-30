<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('invoice_items', function (Blueprint $table) {
            $table->engine = 'InnoDB';
    $table->id();

    $table->foreignId('invoice_id')
          ->constrained('invoices')
          ->cascadeOnDelete();

    $table->foreignId('product_id')
          ->nullable()
          ->constrained('products') // 👈 هادي هي المهمة
          ->nullOnDelete();

    $table->string('product_name');
    $table->integer('quantity')->default(1);
    $table->decimal('rate', 10, 2)->default(0);
    $table->decimal('total', 10, 2)->default(0);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
