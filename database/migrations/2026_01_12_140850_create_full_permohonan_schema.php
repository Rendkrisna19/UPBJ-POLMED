<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Master Unit
        Schema::create('tb_units', function (Blueprint $table) {
            $table->id();
            $table->string('nama_unit'); // Contoh: Jurusan TI, Keuangan
            $table->timestamps();
        });

        // 2. Tabel Header Permohonan
        Schema::create('tb_permohonans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yang input
            $table->unsignedBigInteger('unit_id'); // Unit pengirim
            $table->string('judul');
            $table->date('tanggal');
            $table->string('file_pdf')->nullable(); // Path file upload
            $table->enum('status', ['Baru', 'Proses', 'Selesai', 'Ditolak'])->default('Baru');
            $table->timestamps();
        });

        // 3. Tabel Detail Item
        Schema::create('tb_item_permohonans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained('tb_permohonans')->onDelete('cascade');
            $table->string('nama_item'); // Item disimpan disini
            $table->integer('jumlah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_item_permohonans');
        Schema::dropIfExists('tb_permohonans');
        Schema::dropIfExists('tb_units');
    }
};