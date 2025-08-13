<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LessonType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                 $id
 * @property int                 $course_id
 * @property string              $title
 * @property string|null         $description
 * @property int                 $order
 * @property LessonType          $type
 * @property string|null         $content_url
 * @property string|null         $body
 *
 * @property-read \App\Models\Course                 $course
 * @property-read \Illuminate\Support\Collection|\App\Models\Section[]    $sections
 * @property-read \Illuminate\Support\Collection|\App\Models\Checkpoint[] $checkpoints
 * @method static create(mixed $data)
 */
class Lesson extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Touch the parent course when this model is updated.
     *
     * @var array<int, string>
     */
    protected $touches = ['course'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'order',
        'type',
        'content_url',
        'body',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'type'  => LessonType::class,
        'order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Lesson $lesson): void {
            if (is_null($lesson->order)) {
                $max = (int) (Lesson::where('course_id', $lesson->course_id)->max('order') ?? 0);
                $lesson->order = $max + 1;
            }
        });
    }

    /**
     * Parent course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Sections for this lesson, ordered.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    /**
     * Checkpoints for this lesson.
     */
    public function checkpoints(): HasMany
    {
        return $this->hasMany(Checkpoint::class);
    }

    /**
     * Scope: order by the `order` attribute.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
