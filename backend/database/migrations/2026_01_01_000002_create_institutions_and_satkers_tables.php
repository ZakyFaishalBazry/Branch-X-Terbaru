<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // TNI_AL, TNI_AU, MABES_TNI
            $table->string('name', 100);
            $table->string('strategy_focus', 150);
            $table->text('strategy_description')->nullable();
            $table->timestamps();
        });

        Schema::create('satkers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('pic_mandiri_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kode_satker', 40)->unique();
            $table->string('nama_satker', 180);
            $table->string('jenis_satker', 80); // Operasional, Logistik, Pendidikan, Markas, Kesehatan
            $table->unsignedInteger('jumlah_personel')->default(0);
            $table->unsignedInteger('existing_payroll')->nullable(); // null = Belum Tersedia (GIV)
            $table->boolean('giv_available')->default(true);
            $table->enum('prioritas', ['High', 'Medium', 'Low'])->default('Medium');
            $table->enum('status_akuisisi', ['On Track', 'On Progress', 'Follow Up', 'Blocked', 'Closed'])->default('On Progress');
            $table->decimal('estimasi_dpk_miliar', 10, 2)->default(0);
            $table->text('next_action')->nullable();
            $table->date('target_closing')->nullable();
            $table->timestamps();

            $table->index(['institution_id', 'status_akuisisi']);
            $table->index(['prioritas', 'pic_mandiri_id']);
        });

        Schema::create('satker_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('satker_id')->constrained('satkers')->cascadeOnDelete();
            $table->string('nama', 120)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('bagian_unit', 120)->nullable();
            $table->string('nomor_kontak', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->enum('status_hubungan', ['Belum Ada PIC', 'Kontak Awal', 'Aktif', 'Sangat Baik'])->default('Belum Ada PIC');
            $table->timestamps();
        });

        Schema::create('payroll_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('satker_id')->constrained('satkers')->cascadeOnDelete();
            $table->string('periode', 20); // e.g., 2026-11
            $table->unsignedInteger('total_personel');
            $table->unsignedInteger('existing_payroll')->nullable();
            $table->decimal('penetration_rate', 5, 2)->nullable();
            $table->string('source', 50)->default('Simulasi');
            $table->timestamps();

            $table->unique(['satker_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_records');
        Schema::dropIfExists('satker_contacts');
        Schema::dropIfExists('satkers');
        Schema::dropIfExists('institutions');
    }
};
