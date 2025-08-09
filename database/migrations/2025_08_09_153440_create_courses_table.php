<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the courses table.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table): void {
            $table->id();

            // Arabic-friendly text: rely on connection defaults, but make it explicit too.
            $table->string('title', 255);
            $table->text('description');

            $table->foreignId('author_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->index();

            $table->timestamp('published_at')->nullable();

            $table->softDeletes();
            $table->timestamps();

            // Ensure utf8mb4 for Arabic
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
