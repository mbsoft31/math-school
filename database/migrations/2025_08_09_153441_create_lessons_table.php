<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the lessons table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete()
                ->index();

            $table->string('title', 255);
            $table->text('description')->nullable();

            $table->unsignedSmallInteger('order');
            $table->enum('type', ['video', 'pdf', 'markdown']);

            // Either content_url (video/pdf) or body (markdown)
            $table->string('content_url', 2048)->nullable();
            $table->longText('body')->nullable();

            $table->softDeletes();
            $table->timestamps();

            // Uniqueness: lesson order is unique per course
            $table->unique(['course_id', 'order'], 'lessons_course_order_unique');

            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
