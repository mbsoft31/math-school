<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int         $id
 * @property int         $lesson_id
 * @property string      $title
 * @property int         $order
 * @property string      $body
 *
 * @property-read \App\Models\Lesson $lesson
 */
class Section extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'lesson_id',
        'title',
        'order',
        'body',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Section $section): void {
            if (is_null($section->order)) {
                $max = (int) (Section::where('lesson_id', $section->lesson_id)->max('order') ?? 0);
                $section->order = $max + 1;
            }
        });
    }

    /**
     * Parent lesson.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Scope: order by the `order` attribute.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
