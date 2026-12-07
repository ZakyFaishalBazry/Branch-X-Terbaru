<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('satker_id')->nullable()->constrained('satkers')->nullOnDelete();
            $table->foreignId('pic_mandiri_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_vendor', 180);
            $table->enum('level_vendor', ['L1', 'L2', 'L3'])->default('L1');
            $table->enum('jenis_belanja', ['Belanja Pegawai', 'Belanja Modal', 'Belanja Operasional']);
            $table->string('existing_bank', 100)->default('Non-Mandiri');
            $table->string('potensi_bisnis', 200);
            $table->decimal('estimasi_dpk_miliar', 10, 2)->default(0);
            $table->unsignedInteger('potensi_payroll')->default(0);
            $table->string('produk_existing', 150)->nullable();
            $table->string('pic_vendor_nama', 120)->nullable();
            $table->string('pic_vendor_kontak', 50)->nullable();
            $table->text('kendala')->nullable();
            $table->text('next_action')->nullable();
            $table->enum('status_akuisisi', ['Existing Mandiri', 'On Progress', 'Follow Up', 'Prospek Baru', 'Blocked'])->default('Prospek Baru');
            $table->timestamps();

            $table->index(['institution_id', 'level_vendor', 'status_akuisisi']);
        });

        Schema::create('vendor_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('satker_id')->constrained('satkers')->cascadeOnDelete();
            $table->foreignId('parent_vendor_id')->nullable()->constrained('vendors')->cascadeOnDelete();
            $table->foreignId('child_vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->string('relationship_type', 80)->default('Sub-kontraktor');
            $table->timestamps();

            $table->index(['satker_id', 'parent_vendor_id']);
        });

        Schema::create('business_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pic_mandiri_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_usaha', 180);
            $table->enum('kategori', ['Horeka', 'Perkantoran', 'Rumah Sakit', 'Klinik', 'Sekolah', 'Kampus', 'UMKM']);
            $table->string('area', 120);
            $table->string('potensi_produk', 180);
            $table->enum('prioritas', ['High', 'Medium', 'Low'])->default('Medium');
            $table->enum('status', ['Existing Nasabah', 'Dalam Proses', 'Potensi Baru', 'Follow Up'])->default('Potensi Baru');
            $table->decimal('latitude', 10, 7)->nullable(); // Only commercial area coordinates, never military facilities
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['kategori', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_areas');
        Schema::dropIfExists('vendor_relationships');
        Schema::dropIfExists('vendors');
    }
};
