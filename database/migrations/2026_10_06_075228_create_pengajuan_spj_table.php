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
        Schema::create('pengajuan_spj', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_spj')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pengajuan');
            $table->string('sub_kegiatan');
            $table->decimal('jumlah_uang', 15, 2);
            $table->text('uraian');
            $table->string('bukti_pembayaran')->nullable();
            $table->string('status')->default('DRAFT');
            $table->text('catatan_verifikator')->nullable();
            $table->text('catatan_bendahara')->nullable();
            $table->dateTime('tanggal_dikirim')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->dateTime('tanggal_finalisasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_spj');
    }
};
