<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('orders', function (Blueprint $table) {
			$table->id();
			// user yang melakukan pembelian (boleh null untuk guest)
			$table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

			// info meja & nama pembeli
			$table->string('customer_name')->nullable();
			$table->string('table_number')->nullable();

			// status pembayaran & metode
			$table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
			$table->enum('payment_method', ['qris', 'cash'])->nullable();
			$table->timestamp('paid_at')->nullable();

			// status produksi
			$table->enum('production_status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');

			// ringkasan nominal
			$table->unsignedBigInteger('subtotal_amount')->default(0);
			$table->unsignedBigInteger('discount_amount')->default(0);
			$table->unsignedBigInteger('total_amount')->default(0);

			$table->timestamps();

			$table->index(['payment_status', 'production_status', 'paid_at']);
			$table->index(['created_at']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('orders');
	}
};