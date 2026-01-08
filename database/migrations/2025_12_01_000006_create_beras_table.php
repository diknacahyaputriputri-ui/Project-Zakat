<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konversi_beras', function (Blueprint $table) {
            $table->id();
            $table->float('liter');
            $table->float('kg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konversi_beras');
    }
};