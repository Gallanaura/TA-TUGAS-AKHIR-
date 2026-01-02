<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('order_items', function (Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
			$table->foreignId('product_id')->constrained('products')->restrictOnDelete();

			$table->unsignedInteger('quantity');
			$table->unsignedBigInteger('unit_price');   // harga per item saat transaksi
			$table->unsignedBigInteger('subtotal');     // unit_price * quantity

			// status produksi per item (opsional, jika butuh granular)
			$table->enum('production_status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');

			$table->timestamps();

			$table->index(['product_id']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('order_items');
	}
};