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
        Schema::create('notif', function (Blueprint $table) {
            $table->id();
            $table->string('message');
            $table->boolean('lu')->default(false);
            $table->dateTime('date_lecture')->nullable();
            $table->timestamp('date_envoi')->nullable();
            $table->enum('type', ['mail', 'in_app'])->default('in_app');
            $table->foreignId('tache_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notif');
    }
};
