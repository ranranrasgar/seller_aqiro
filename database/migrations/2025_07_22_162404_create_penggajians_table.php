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
        Schema::create('penggajian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_karyawan');
            $table->date('periode'); // Contoh: 2025-07-01 (gunakan tanggal awal bulan)
            $table->integer('gaji_pokok');
            $table->integer('tunjangan')->default(0);
            $table->integer('potongan')->default(0);
            $table->integer('total_gaji');
            $table->string('file_pdf')->nullable(); // path slip gaji PDF
            $table->string('keterangan')->nullable(); // path slip gaji PDF

            $table->timestamps();

            $table->foreign('id_karyawan')->references('id')->on('karyawan')->onDelete('cascade');

            // $table->unique(['karyawan_id', 'periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian');
    }
};
