<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete(); 
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('developer');
        $table->unsignedSmallInteger('year');
        $table->string('status')->default('Draft');
        $table->text('description')->nullable();
        $table->softDeletes(); 
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('games');
}
};
