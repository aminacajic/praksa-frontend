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
        Schema::create('galerija', function (Blueprint $table) {
            $table->id();
            // foreignId('sport_id') stvara vezu i automatski se povezuje na id u tabeli 'sportovi'
            $table->foreignId('sport_id')->constrained('sportovi')->onDelete('cascade');
            $table->string('slika', 255);
            $table->integer('redoslijed')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galerija');
    }
};
