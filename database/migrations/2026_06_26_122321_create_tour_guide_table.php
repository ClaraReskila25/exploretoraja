<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('tour_guide', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('age'); 
        $table->string('gender', 20); 
        $table->string('origin'); 
        $table->string('languages'); 
        $table->string('phone');
        $table->string('email')->unique(); 
        $table->bigInteger('price_per_day');
        $table->string('image');
        $table->text('bio'); 
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('tour_guide');
    }
};