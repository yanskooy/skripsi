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
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('kode_kriteria', 30)->unique();
            $table->string('nama_kriteria', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('bobot', 6, 4)->default(0);
            $table->enum('sifat', ['benefit', 'cost'])->default('benefit');
            $table->unsignedInteger('skala_min')->default(0);
            $table->unsignedInteger('skala_max')->default(100);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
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
        Schema::dropIfExists('kriteria');
    }
};

