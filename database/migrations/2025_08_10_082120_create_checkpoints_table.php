<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkpoints', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('lesson_id')
                ->constrained('lessons')
                ->cascadeOnDelete()
                ->index();

            $table->foreignId('question_id')
                ->nullable()
                ->constrained('questions')
                ->cascadeOnDelete()
                ->nullOnDelete();

            // You can add optional fields here later (e.g., trigger_type, time_offset, section_order, etc.)
            $table->timestamps();

            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkpoints');
    }
};
