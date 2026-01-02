<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('products', function (Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->text('description')->nullable();
			$table->unsignedInteger('stock')->default(0);
			$table->unsignedBigInteger('price'); // dalam rupiah
			$table->boolean('is_active')->default(true);
			$table->timestamps();

			$table->index(['is_active', 'stock']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('products');
	}
};