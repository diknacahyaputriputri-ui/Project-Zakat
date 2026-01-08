<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMustahiqTable extends Migration
{
    public function up(): void
    {
        Schema::create('mustahiq', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('kategori', [
                'fakir',
                'miskin',
                'amil',
                'muallaf',
                'gharim',
                'fi_sabilillah',
                'ibnu_sabil'
            ]);
            $table->text('alamat')->nullable();
            $table->timestamps(); // penting untuk latest()
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mustahiq');
    }
}
