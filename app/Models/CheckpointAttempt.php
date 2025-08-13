<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttemptStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int                   $id
 * @property int                   $checkpoint_id
 * @property int                   $user_id
 * @property AttemptStatus         $status
 * @property float|null            $score
 * @property CarbonImmutable|null  $started_at
 * @property CarbonImmutable|null  $submitted_at
 */
class CheckpointAttempt extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'checkpoint_id',
        'user_id',
        'status',
        'score',
        'started_at',
        'submitted_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'status'       => AttemptStatus::class,
        'score'        => 'decimal:2',
        'started_at'   => 'immutable_datetime',
        'submitted_at' => 'immutable_datetime',
    ];

    public function checkpoint(): BelongsTo
    {
        return $this->belongsTo(Checkpoint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answer(): HasOne
    {
        return $this->hasOne(CheckpointAnswer::class, 'attempt_id');
    }
}
