<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkpoint_answers', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('attempt_id')
                ->constrained('checkpoint_attempts')
                ->cascadeOnDelete()
                ->index();

            // Simple shape; you can evolve into structured MCQ later
            $table->longText('answer_text')->nullable();
            $table->json('answer_data')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkpoint_answers');
    }
};
