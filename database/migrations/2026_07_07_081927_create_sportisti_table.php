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
        Schema::create('sportisti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained('sportovi')->onDelete('cascade');
            $table->string('ime', 150);
            $table->string('uloga', 100)->nullable();
            $table->text('info')->nullable();
            $table->string('slika', 255)->default('./images/placeholder.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sportisti');
    }
};
