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
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            // field karyawan sesuai dengan KTP
            $table->string('nik', 16)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_hp', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin', 1)->nullable(); // 'L' untuk laki-laki, 'P' untuk perempuan
            $table->string('agama')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('file_slip_gaji', 255)->nullable(); // 'aktif' atau 'nonaktif'

            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_status_pernikahan');
            $table->unsignedBigInteger('id_pendidikan');

            $table->string('no_bpjs_tk', 100)->nullable()->unique();
            $table->string('no_bpjs_kes', 100)->nullable()->unique();
            $table->string('no_rekening', 100)->nullable();
            $table->date('tanggal_masuk')->nullable();

            $table->boolean('is_active')->default(true); // untuk menandakan apakah karyawan masih aktif atau tidak
            $table->timestamps();

            $table->foreign('id_pendidikan')->references('id')->on('pendidikan')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_status_pernikahan')->references('id')->on('status_pernikahan')->onDelete('restrict')->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
