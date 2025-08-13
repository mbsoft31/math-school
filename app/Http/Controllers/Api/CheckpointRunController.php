<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\AttemptStatus;
use App\Enums\TriggerType;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnswerCheckpointRequest;
use App\Http\Requests\StartCheckpointRequest;
use App\Http\Requests\SubmitCheckpointRequest;
use App\Http\Resources\AttemptResource;
use App\Models\Checkpoint;
use App\Models\CheckpointAnswer;
use App\Models\CheckpointAttempt;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class CheckpointRunController extends Controller
{
    /**
     * Start a checkpoint attempt
     *
     * Start (or resume) an active attempt for the authenticated user.
     *
     * @group Runtime: Checkpoints
     * @authenticated
     * @urlParam lesson integer required The lesson ID. Example: 12
     * @urlParam checkpoint integer required The checkpoint ID. Example: 34
     * @response 200 scenario="Started" {"id":1,"checkpoint_id":34,"user_id":5,"status":"started","score":null,...}
     */
    public function start(StartCheckpointRequest $request, Lesson $lesson, Checkpoint $checkpoint): JsonResponse
    {
        // Guard: checkpoint must belong to lesson
        abort_unless($checkpoint->lesson_id === $lesson->id, ResponseAlias::HTTP_NOT_FOUND);

        // Basic trigger integrity (optional but helpful)
        if ($checkpoint->trigger_type === TriggerType::Section && is_null($checkpoint->section_order)) {
            abort(ResponseAlias::HTTP_UNPROCESSABLE_ENTITY, 'section_order is required for section-triggered checkpoints.');
        }
        if ($checkpoint->trigger_type === TriggerType::Time && is_null($checkpoint->timecode_seconds)) {
            abort(ResponseAlias::HTTP_UNPROCESSABLE_ENTITY, 'timecode_seconds is required for time-triggered checkpoints.');
        }

        /** @var int $userId */
        $userId = (int) auth()->id();

        // Return existing active attempt if present
        $existing = CheckpointAttempt::query()
            ->where('checkpoint_id', $checkpoint->id)
            ->where('user_id', $userId)
            ->where('status', AttemptStatus::Started)
            ->first();

        if ($existing) {
            return new AttemptResource($existing->load('checkpoint:id,lesson_id', 'answer'));
        }

        $attempt = CheckpointAttempt::create([
            'checkpoint_id' => $checkpoint->id,
            'user_id'       => $userId,
            'status'        => AttemptStatus::Started,
            'started_at'    => now(),
        ])->load('checkpoint:id,lesson_id', 'answer');

        // Unwrapped top-level JSON (201)
        return response()->json(AttemptResource::make($attempt)->resolve(), ResponseAlias::HTTP_CREATED);
    }

    /**
     * Save/overwrite the current answer
     *
     * @group Runtime: Checkpoints
     * @authenticated
     * @urlParam attempt integer required The attempt ID.
     * @bodyParam answer_text string Example: "My reasoning"
     * @bodyParam answer_data object Example: {"selected":"B"}
     * @response 200 {"id":1,"status":"started","answer":{"answer_text":"My reasoning"}}
     */
    public function answer(AnswerCheckpointRequest $request, CheckpointAttempt $attempt): JsonResponse
    {
        // Disallow edits after completion
        abort_if($attempt->status !== AttemptStatus::Started, ResponseAlias::HTTP_CONFLICT, 'Attempt is not editable.');

        $data = $request->validated();

        $attempt->answer()
            ->updateOrCreate(
                ['attempt_id' => $attempt->id],
                [
                    'answer_text' => $data['answer_text'] ?? null,
                    'answer_data' => $data['answer_data'] ?? null,
                ]
            );

        return response()->json(AttemptResource::make($attempt)->resolve());
    }

    /**
     * Submit the attempt
     *
     * @group Runtime: Checkpoints
     * @authenticated
     * @urlParam attempt integer required The attempt ID.
     * @response 200 {"id":1,"status":"completed","score":1.0}
     */
    public function submit(SubmitCheckpointRequest $request, CheckpointAttempt $attempt): JsonResponse
    {
        abort_if($attempt->status !== AttemptStatus::Started, Response::HTTP_CONFLICT, 'Attempt already finalized.');

        // Stub scoring: leave null or set 1.0 if answered anything
        $answered = optional($attempt->answer)->answer_text ?? optional($attempt->answer)->answer_data;
        $score = $answered ? 1.0 : null;

        $attempt->update([
            'status'       => AttemptStatus::Completed,
            'score'        => $score,
            'submitted_at' => now(),
        ]);

        return response()->json(AttemptResource::make($attempt)->resolve());
    }
}
