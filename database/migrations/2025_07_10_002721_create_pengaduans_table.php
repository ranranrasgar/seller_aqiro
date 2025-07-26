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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            // Field tabel pengaduan
            // $table->foreign('id_karyawan')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('id_karyawan');
            $table->unsignedBigInteger('id_jns_pengaduan');
            $table->string('no_pengaduan')->unique()->nullable();
            $table->dateTime('tgl_pengaduan')->nullable();
            $table->string('judul', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('status', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('id_karyawan')
                ->references('id')->on('karyawan')
                ->onDelete('restrict')->onUpdate('restrict');

            $table->foreign('id_jns_pengaduan')
                ->references('id')->on('pengaduan_jenis')
                ->onDelete('restrict')->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};