<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('muzaki_kwitansi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('muzaki_id')->constrained('muzaki')->onDelete('cascade');
            $table->string('kwitansi_no')->index();       // e.g. 001/MBR/1445H
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('muzaki_kwitansi');
    }
};
