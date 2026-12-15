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
            $table->string('no_hp', 20)->nullable()->after('password');
            $table->string('role', 20)->default('Pelanggan')->after('no_hp');
            $table->string('google_id')->nullable()->unique()->after('role');
            $table->string('avatar', 1024)->nullable()->after('google_id');
            $table->boolean('is_active')->default(true)->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['no_hp', 'role', 'google_id', 'avatar', 'is_active']);
        });
    }
};
