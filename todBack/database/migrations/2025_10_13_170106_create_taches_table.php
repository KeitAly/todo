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
        Schema::create('taches', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->dateTime('date_limite')->nullable();
            $table->enum('statut', ['brouillon','en_attente', 'en_cours', 'terminee'])->default('en_attente');
            $table->enum('priorite', ['basse', 'normale', 'haute'])->default('normale');
            $table->dateTime('date_rappel')->nullable();
            $table->double('intervalleRappel')->default(5);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('valeurId')->nullable();
            $table->foreign('valeurId')->references('id')->on('valeurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
