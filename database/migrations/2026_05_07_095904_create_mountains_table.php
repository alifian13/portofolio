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
    Schema::create('mountains', function (Blueprint $table) {
        $table->id();
        $table->string('name'); 
        $table->string('cover_image')->nullable(); 
        $table->longText('content')->nullable();
        $table->timestamps();
    });
}
};
