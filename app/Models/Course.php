<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                       $id
 * @property string                    $title
 * @property string                    $description
 * @property int                       $author_id
 * @property CarbonImmutable|null      $published_at
 * @property CarbonImmutable|null      $created_at
 * @property CarbonImmutable|null      $updated_at
 * @property CarbonImmutable|null      $deleted_at
 *
 * @property-read \App\Models\User     $author
 * @property-read \Illuminate\Support\Collection|\App\Models\Lesson[] $lessons
 * @method static create(mixed $validated)
 */
class Course extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'author_id',
        'published_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'immutable_datetime',
    ];

    /**
     * Author of the course.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Lessons belonging to this course, ordered by the `order` column.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * Scope: only courses that are published (published_at <= now()).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
