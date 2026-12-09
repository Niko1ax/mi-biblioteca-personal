<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('genre_id')
                ->constrained('genres')
                ->restrictOnDelete();

            $table->string('title', 255);
            $table->string('author', 150);
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->string('publisher', 150)->nullable();

            $table->enum('status', [
                'pending',
                'reading',
                'read',
                'abandoned'
            ])->default('pending');

            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('review')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};