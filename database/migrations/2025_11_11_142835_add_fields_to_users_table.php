<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			// role: admin/user
			$table->enum('role', ['admin', 'user'])->default('user')->after('password');
			// total poin saat ini
			$table->unsignedInteger('points')->default(0)->after('role');
			// opsional: nama tampilan user (jika perlu)
			$table->string('display_name')->nullable()->after('name');
		});
	}

	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn(['role', 'points', 'display_name']);
		});
	}
};