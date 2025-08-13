<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckpointStoreRequest;
use App\Http\Requests\CheckpointUpdateRequest;
use App\Models\Checkpoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * Admin Checkpoint CRUD controller.
 */
class CheckpointController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Checkpoint::class, 'checkpoint');
    }

    /**
     * Display a listing of checkpoints.
     */
    public function index(): JsonResponse
    {
        $checkpoints = Checkpoint::query()
            ->with('lesson:id,title,course_id')
            ->latest('id')
            ->paginate(20);

        return response()->json($checkpoints);
    }

    /**
     * Create a checkpoint
     *
     * @group Admin: Checkpoints
     * @authenticated
     * @bodyParam lesson_id integer required
     * @bodyParam question_id integer nullable
     * @bodyParam trigger_type string required One of: time, section.
     * @bodyParam timecode_seconds integer nullable Required when trigger_type=time. Example: 75
     * @bodyParam section_order integer nullable Required when trigger_type=section. Example: 2
     * @bodyParam required boolean Defaults true.
     * @bodyParam hint string nullable
     * @response 201 {"id":10,"lesson_id":1,"trigger_type":"section","section_order":2,"required":true,"hint":"..."}
     */
    public function store(CheckpointStoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($data['trigger_type'] === 'time') {
            $data['section_order'] = null;
        } else { // section
            $data['timecode_seconds'] = null;
        }

        $checkpoint = Checkpoint::create($data);

        return response()->json(
            $checkpoint->load('lesson:id,title,course_id'),
            ResponseAlias::HTTP_CREATED
        );
    }

    /** @group Admin: Checkpoints @authenticated
     * @apiResource App\Http\Resources\CheckpointResource
     * @apiResourceModel App\Models\Checkpoint
     */
    public function show(Checkpoint $checkpoint): JsonResponse
    {
        $checkpoint->load('lesson:id,title,course_id');

        return response()->json($checkpoint);
    }

    /**
     * Update a checkpoint
     *
     * @group Admin: Checkpoints
     * @authenticated
     * @urlParam checkpoint integer required
     * @bodyParam trigger_type string One of: time, section.
     * @bodyParam timecode_seconds integer nullable Required when trigger_type=time.
     * @bodyParam section_order integer nullable Required when trigger_type=section.
     * @response 200 {"id":10,"trigger_type":"time","timecode_seconds":90}
     */
    public function update(CheckpointUpdateRequest $request, Checkpoint $checkpoint): JsonResponse
    {
        $data = $request->validated();
        $trigger = $data['trigger_type'] ?? $checkpoint->trigger_type?->value;

        if ($trigger === 'time') {
            $data['section_order'] = null;
        } else {
            $data['timecode_seconds'] = null;
        }

        $checkpoint->update($data);

        return response()->json($checkpoint->fresh()->load('lesson:id,title,course_id'));
    }

    /** @group Admin: Checkpoints @authenticated
     * @response 204
     */
    public function destroy(Checkpoint $checkpoint): JsonResponse
    {
        $checkpoint->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
