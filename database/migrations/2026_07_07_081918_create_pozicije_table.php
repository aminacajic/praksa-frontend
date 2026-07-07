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
        Schema::create('pozicije', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained('sportovi')->onDelete('cascade');
            $table->string('naziv', 100);
            $table->timestamps();
            //UNIQUE ključ za kombinaciju sport_id i naziv
            $table->unique(['sport_id', 'naziv'], 'uk_sport_poz');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pozicije');
    }
};
