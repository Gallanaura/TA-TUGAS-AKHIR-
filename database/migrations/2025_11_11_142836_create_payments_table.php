<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('payments', function (Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();

			$table->enum('method', ['qris', 'cash'])->default('qris');
			$table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');

			// referensi QRIS / invoice / acquirer id
			$table->string('reference')->nullable();

			$table->unsignedBigInteger('amount');
			$table->timestamp('paid_at')->nullable();
			$table->json('meta')->nullable(); // simpan payload dari gateway bila perlu

			$table->timestamps();

			$table->index(['status', 'method', 'paid_at']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('payments');
	}
};