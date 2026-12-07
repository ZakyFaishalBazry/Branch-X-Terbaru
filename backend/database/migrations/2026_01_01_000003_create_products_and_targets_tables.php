<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // PAYROLL, LIVIN, KSM, KPR, KKB, CC, DPK
            $table->string('name', 100);
            $table->enum('unit_type', ['count', 'currency_miliar'])->default('count');
            $table->boolean('is_credit_product')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('satker_id')->constrained('satkers')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('existing_value', 12, 2)->default(0);
            $table->decimal('potensi_tambahan', 12, 2)->default(0);
            $table->decimal('target_akuisisi', 12, 2)->default(0);
            $table->decimal('realisasi', 12, 2)->default(0);
            $table->string('strategi', 150)->nullable();
            $table->timestamps();

            $table->unique(['satker_id', 'product_id']);
        });

        Schema::create('product_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('periode', 20); // e.g., 2026-11
            $table->decimal('target_value', 14, 2);
            $table->decimal('actual_value', 14, 2)->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'periode']);
        });

        Schema::create('product_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('weight_percent', 5, 2)->default(0);
            $table->boolean('requires_internal_validation')->default(false);
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_weights');
        Schema::dropIfExists('product_targets');
        Schema::dropIfExists('product_opportunities');
        Schema::dropIfExists('products');
    }
};
