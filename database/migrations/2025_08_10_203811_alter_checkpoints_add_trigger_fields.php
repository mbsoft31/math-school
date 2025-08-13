<?php

declare(strict_types=1);

use App\Enums\TriggerType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('checkpoints')) {
            return; // created earlier in Phase 5 fix
        }

        Schema::table('checkpoints', function (Blueprint $table): void {
            $table->enum('trigger_type', [TriggerType::Time->value, TriggerType::Section->value])
                ->nullable()
                ->after('question_id');
            $table->unsignedInteger('timecode_seconds')->nullable()->after('trigger_type');
            $table->unsignedSmallInteger('section_order')->nullable()->after('timecode_seconds');
            $table->boolean('required')->default(true)->after('section_order');
            $table->text('hint')->nullable()->after('required');

            // Useful uniqueness to prevent two checkpoints on same section
            $table->unique(
                ['lesson_id', 'section_order', 'trigger_type'],
                'checkpoints_lesson_section_trigger_unique'
            );
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('checkpoints')) {
            return;
        }

        Schema::table('checkpoints', function (Blueprint $table): void {
            try {
                $table->dropUnique('checkpoints_lesson_section_trigger_unique');
            } catch (\Throwable $e) {}
            $table->dropColumn(['trigger_type', 'timecode_seconds', 'section_order', 'required', 'hint']);
        });
    }
};
