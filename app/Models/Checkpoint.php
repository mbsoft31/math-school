<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TriggerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                    $id
 * @property int                    $lesson_id
 * @property int|null               $question_id
 * @property TriggerType|null       $trigger_type
 * @property int|null               $timecode_seconds
 * @property int|null               $section_order
 * @property bool                   $required
 * @property string|null            $hint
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
        'trigger_type',
        'timecode_seconds',
        'section_order',
        'required',
        'hint',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'trigger_type'     => TriggerType::class,
        'timecode_seconds' => 'integer',
        'section_order'    => 'integer',
        'required'         => 'boolean',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(CheckpointAttempt::class);
    }
}
