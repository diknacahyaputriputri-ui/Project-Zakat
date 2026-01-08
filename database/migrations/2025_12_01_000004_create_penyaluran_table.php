<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenyaluranTable extends Migration
{
    public function up(): void
    {
        Schema::create('penyaluran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mustahiq_id')->constrained('mustahiq')->onDelete('cascade');
            $table->string('nama_petugas');
            $table->string('wilayah_penyaluran');
            $table->integer('jumlah_mustahiq')->nullable();
            $table->text('isi_amplop')->nullable();
            $table->integer('jumlah_zakat_fitrah')->nullable();
            $table->integer('jumlah_zakat_maal')->nullable();
            $table->integer('jumlah_infaq_shodaqoh')->nullable();
            $table->integer('jumlah_fidyah')->nullable();
            $table->integer('jumlah_wakaf_tunai')->nullable();
            $table->integer('total')->nullable();              // Kolom total
            $table->date('tanggal_terima')->nullable();
            $table->date('tanggal_balik')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyaluran');
    }
}
