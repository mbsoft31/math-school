<?php

declare(strict_types=1);

use App\Enums\AttemptStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkpoint_attempts', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('checkpoint_id')
                ->constrained('checkpoints')
                ->cascadeOnDelete()
                ->index();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->index();

            $table->enum('status', [
                AttemptStatus::Started->value,
                AttemptStatus::Completed->value,
                AttemptStatus::Skipped->value,
            ])->default(AttemptStatus::Started->value);

            $table->decimal('score', 5, 2)->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // One active (started) attempt per user per checkpoint
            $table->unique(['checkpoint_id', 'user_id', 'status'], 'attempts_unique_active_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkpoint_attempts');
    }
};
