<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('publications', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('journal'); // Nama Jurnal
        $table->string('sinta_rank'); // SINTA 2, SINTA 3, dll
        $table->year('year');
        $table->string('link')->nullable(); // Link ke OJS atau SINTA
        $table->timestamps();
    });
    }
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
