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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('id')->on('siswas')->onDelete('cascade');
            $table->foreignId('siswa_kelas')->constrained('kelas')->on('siswas')->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('id')->on('bukus')->onDelete('cascade');
            $table->date('tanggal_meminjam');
            $table->date('tanggal_dikembalikan');
            $table->enum('status', ['dipinjam', 'dikembalikan', 'hilang'])->default('dipinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
