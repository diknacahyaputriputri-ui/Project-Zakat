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
        Schema::table('muzaki', function (Blueprint $table) {
            $table->string('jenis_zakat', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('muzaki', function (Blueprint $table) {
            $table->enum('jenis_zakat', ['fitrah']);
        });
    }

};
