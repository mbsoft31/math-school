<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the sections table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('lesson_id')
                ->constrained('lessons')
                ->cascadeOnDelete()
                ->index();

            $table->string('title', 255);
            $table->unsignedSmallInteger('order');
            $table->longText('body'); // markdown/html

            $table->softDeletes();
            $table->timestamps();

            // Uniqueness: section order is unique per lesson
            $table->unique(['lesson_id', 'order'], 'sections_lesson_order_unique');

            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
