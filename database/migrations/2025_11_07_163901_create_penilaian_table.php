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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id('id_penilaian');
            $table->foreignId('pegawai_id')
                ->constrained('pegawai', 'id_pegawai')
                ->onDelete('cascade');
            $table->foreignId('kriteria_id')
                ->constrained('kriteria', 'id_kriteria')
                ->onDelete('cascade');
            $table->date('periode')->comment('Periode penilaian, format YYYY-MM-01');
            $table->decimal('nilai', 8, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['pegawai_id', 'kriteria_id', 'periode'], 'penilaian_unique_periode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penilaian');
    }
};

