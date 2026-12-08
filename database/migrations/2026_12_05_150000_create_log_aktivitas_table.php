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
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pengguna');
            $table->string('peran_pengguna', 50)->nullable();
            $table->foreignId('pengaduan_id')->nullable()->constrained('pengaduans')->nullOnDelete();
            $table->string('kode_tiket', 50)->nullable();
            $table->string('modul', 50);
            $table->string('aksi', 50);
            $table->string('status_sebelum', 30)->nullable();
            $table->string('status_sesudah', 30)->nullable();
            $table->text('deskripsi');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index('pengaduan_id');
            $table->index('kode_tiket');
            $table->index('modul');
            $table->index('aksi');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
