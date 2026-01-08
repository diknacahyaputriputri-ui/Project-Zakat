<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMuzakiTable extends Migration
{
    public function up(): void
    {
        Schema::create('muzaki', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->before('nama')->nullable();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->enum('jenis_zakat', ['fitrah', 'mal', 'infak', 'sedekah']);
            $table->integer('jumlah_uang')->nullable();
            $table->float('jumlah_beras_liter')->nullable();
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('muzaki');
        $table->dropColumn('nik');
    }

}
