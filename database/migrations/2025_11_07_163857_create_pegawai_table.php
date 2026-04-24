<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id('id_pegawai');
            $table->string('kode_pegawai', 30)->unique();
            $table->string('nama', 150);
            $table->string('jabatan', 100)->nullable();
            $table->string('divisi', 100)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->enum('status_kepegawaian', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pegawai');
    }
};

