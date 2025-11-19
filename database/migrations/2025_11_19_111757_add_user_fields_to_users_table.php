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
            $table->string('dni', 8)->nullable()->unique();
            $table->string('phone', 9)->nullable()->unique();
            $table->string('pin', 4)->nullable();
            $table->string('username')->nullable()->unique();
            $table->string('full_name')->nullable();
            $table->enum('gender', ['Femenino', 'Masculino'])->default('Femenino');
            $table->boolean('phone_verified')->default(false);
            $table->timestamp('phone_verified_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['dni', 'phone', 'pin', 'username', 'full_name', 'gender', 'phone_verified', 'phone_verified_at']);
        });
    }
};
