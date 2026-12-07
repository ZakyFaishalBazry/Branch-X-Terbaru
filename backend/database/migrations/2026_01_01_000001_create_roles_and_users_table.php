<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique(); // kepala_cabang, rm_sales, teller_cs, administrator
            $table->string('display_name', 100);
            $table->json('permissions');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('email', 150)->unique();
            $table->string('nip', 30)->nullable();
            $table->string('jabatan', 100)->default('RM / Sales');
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->boolean('operational_available')->default(true); // for Teller/CS availability
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
