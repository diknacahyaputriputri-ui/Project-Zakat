<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('muzaki_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('muzaki_id')->constrained('muzaki')->onDelete('cascade');
            $table->string('scan_file')->nullable();   // path storage
            $table->text('scan_text')->nullable();     // hasil OCR
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('muzaki_scans');
    }
};
