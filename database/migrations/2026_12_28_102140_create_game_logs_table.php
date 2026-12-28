<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Null when the logged title is not in the catalogue
            $table->foreignId('game_id')->nullable()->constrained()->nullOnDelete();
            $table->string('game_title');
            $table->date('date_played');
            $table->string('status');
            $table->unsignedTinyInteger('rating');
            $table->text('review')->nullable();
            $table->string('tags')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_logs');
    }
};
