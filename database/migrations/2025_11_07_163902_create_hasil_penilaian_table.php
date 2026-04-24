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
        Schema::create('hasil_penilaian', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('pegawai_id')
                ->constrained('pegawai', 'id_pegawai')
                ->onDelete('cascade');
            $table->date('periode')->comment('Periode perhitungan SMART');
            $table->decimal('nilai_akhir', 10, 4)->default(0);
            $table->unsignedInteger('ranking')->nullable();
            $table->enum('status_bonus', ['layak', 'tidak_layak'])->nullable();
            $table->text('rekomendasi')->nullable();
            $table->json('detail_perhitungan')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();

            $table->unique(['pegawai_id', 'periode'], 'hasil_penilaian_unique_periode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hasil_penilaian');
    }
};

