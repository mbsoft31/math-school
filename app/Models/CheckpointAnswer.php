<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int         $id
 * @property int         $attempt_id
 * @property string|null $answer_text
 * @property array|null  $answer_data
 */
class CheckpointAnswer extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'attempt_id',
        'answer_text',
        'answer_data',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'answer_data' => 'array',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(CheckpointAttempt::class, 'attempt_id');
    }
}
