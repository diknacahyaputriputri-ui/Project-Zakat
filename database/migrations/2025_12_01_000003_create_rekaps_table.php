<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRekapsTable extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->integer('total_masuk_uang')->default(0);
            $table->float('total_masuk_beras_liter')->default(0);
            $table->integer('total_penyaluran_uang')->default(0);
            $table->float('total_penyaluran_beras_kg')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_harian');
    }
}
