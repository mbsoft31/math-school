<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AttemptStatus;
use App\Models\Checkpoint;
use App\Models\CheckpointAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CheckpointAttempt>
 */
class CheckpointAttemptFactory extends Factory
{
    protected $model = CheckpointAttempt::class;

    public function definition(): array
    {
        return [
            'checkpoint_id' => Checkpoint::factory(),
            'user_id'       => User::factory(),
            'status'        => AttemptStatus::Started,
            'score'         => null,
            'started_at'    => now(),
            'submitted_at'  => null,
        ];
    }
}
