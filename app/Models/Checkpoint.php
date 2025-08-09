<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Minimal Checkpoint model for relations.
 *
 * NOTE: Table schema is assumed; we only add safe relations here.
 *       We’ll expand fields in Phase 3 once your checkpoint structure is finalized.
 *
 * @property int         $id
 * @property int         $lesson_id
 * @property int|null    $question_id
 *
 * @property-read \App\Models\Lesson   $lesson
 * @property-read \App\Models\Question $question
 */
class Checkpoint extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'lesson_id',
        'question_id',
    ];

    /**
     * Parent lesson.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Linked question (if your schema includes it).
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
