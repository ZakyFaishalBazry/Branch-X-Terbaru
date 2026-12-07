<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('acquisitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pic_mandiri_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->string('target_akuisisi', 180);
            $table->enum('ekosistem', ['TNI AL', 'TNI AU', 'Mabes TNI', 'Vendor', 'Area Bisnis']);
            $table->string('produk', 100);
            $table->decimal('target_nilai', 12, 2)->default(0);
            $table->decimal('realisasi_nilai', 12, 2)->default(0);
            $table->enum('stage', ['Identifikasi', 'Pendekatan', 'Penawaran', 'Negosiasi', 'Realisasi'])->default('Identifikasi');
            $table->enum('prioritas', ['High', 'Medium', 'Low'])->default('Medium');
            $table->text('kendala')->nullable();
            $table->text('next_action');
            $table->date('due_date');
            $table->enum('status', ['On Track', 'On Progress', 'Follow Up', 'Blocked', 'Converted'])->default('On Progress');
            $table->timestamps();

            $table->index(['stage', 'status', 'due_date']);
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acquisition_id')->nullable()->constrained('acquisitions')->nullOnDelete();
            $table->foreignId('satker_id')->nullable()->constrained('satkers')->nullOnDelete();
            $table->foreignId('pic_mandiri_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis_aktivitas', ['Meeting', 'Canvassing', 'Kunjungan', 'Penawaran Produk', 'Follow Up', 'Negosiasi']);
            $table->string('target_nama', 180);
            $table->text('hasil_pertemuan')->nullable();
            $table->text('kendala')->nullable();
            $table->text('next_action')->nullable();
            $table->date('due_date')->nullable();
            $table->enum('status', ['Terjadwal', 'Selesai', 'Overdue'])->default('Terjadwal');
            $table->timestamps();

            $table->index(['tanggal', 'status', 'pic_mandiri_id']);
        });

        Schema::create('data_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('module', 60);
            $table->string('filename', 255);
            $table->unsignedInteger('rows_processed')->default(0);
            $table->unsignedInteger('rows_failed')->default(0);
            $table->enum('status', ['Success', 'Partial', 'Failed'])->default('Success');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity_type', 80);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['entity_type', 'created_at']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 160);
            $table->text('message');
            $table->enum('type', ['info', 'warning', 'danger', 'success'])->default('info');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('data_imports');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('acquisitions');
    }
};
