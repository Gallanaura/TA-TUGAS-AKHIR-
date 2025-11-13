<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('points_transactions', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
			$table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

			// earn: +points setiap pembelian; redeem: -points saat ditukar kopi
			$table->enum('type', ['earn', 'redeem']);
			$table->integer('points'); // bisa negatif untuk redeem (atau gunakan type untuk tanda)
			$table->string('description')->nullable();

			$table->timestamps();

			$table->index(['user_id', 'type', 'created_at']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('points_transactions');
	}
};