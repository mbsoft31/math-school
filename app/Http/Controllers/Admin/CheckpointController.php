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
     * Store a newly created checkpoint.
     */
    public function store(CheckpointStoreRequest $request): JsonResponse
    {
        $checkpoint = Checkpoint::create($request->validated());

        return response()->json($checkpoint->load('lesson:id,title,course_id'), ResponseAlias::HTTP_CREATED);
    }

    /**
     * Display the specified checkpoint.
     */
    public function show(Checkpoint $checkpoint): JsonResponse
    {
        $checkpoint->load('lesson:id,title,course_id');

        return response()->json($checkpoint);
    }

    /**
     * Update the specified checkpoint.
     */
    public function update(CheckpointUpdateRequest $request, Checkpoint $checkpoint): JsonResponse
    {
        $checkpoint->update($request->validated());

        return response()->json($checkpoint->fresh()->load('lesson:id,title,course_id'));
    }

    /**
     * Remove the specified checkpoint.
     */
    public function destroy(Checkpoint $checkpoint): JsonResponse
    {
        $checkpoint->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
