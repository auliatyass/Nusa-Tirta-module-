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
    Schema::table('users', function (Blueprint $table) {
        $table->string('username')->unique()->nullable()->after('name');
        $table->unsignedBigInteger('tenant_id')->nullable()->after('username');
        $table->unsignedBigInteger('role_id')->nullable()->after('tenant_id');
        $table->boolean('is_active')->default(true)->after('role_id');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'tenant_id', 'role_id', 'is_active']);
    });
}
};
