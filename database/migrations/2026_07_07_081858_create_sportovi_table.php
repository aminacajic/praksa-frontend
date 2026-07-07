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
        Schema::create('sportovi', function (Blueprint $table) {
            $table->id();
            $table->string('naziv', 255);
            $table->text('opis')->nullable();
            $table->text('savez')->nullable();
            $table->string('slika', 255)->default('./images/placeholder.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sportovi');
    }
};
