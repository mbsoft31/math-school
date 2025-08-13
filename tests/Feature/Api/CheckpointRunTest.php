<?php

declare(strict_types=1);

use App\Enums\TriggerType;
use App\Models\Checkpoint;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;

uses(RefreshDatabase::class);

it('starts, answers, and submits a section-triggered checkpoint', function (): void {
    $user = User::factory()->create();

    /** @var Lesson $lesson */
    $lesson = Lesson::factory()->state(['type' => 'markdown'])->create();
    Section::factory()->for($lesson)->state(['order' => 1])->create();

    /** @var Checkpoint $cp */
    $cp = Checkpoint::factory()->create([
        'lesson_id'       => $lesson->id,
        'trigger_type'    => TriggerType::Section->value,
        'section_order'   => 1,
        'required'        => true,
        'hint'            => 'Think about the definition.',
    ]);

    $this->actingAs($user);

    // Start
    $start = $this->postJson("/api/lessons/{$lesson->id}/checkpoints/{$cp->id}/start")
        ->assertCreated()
        ->json();

    expect($start)->toHaveKeys(['id','checkpoint_id','user_id','status'])
        ->and($start['status'])
        ->toBe('started');

    $attemptId = $start['id'];

    // Answer
    $answer = $this->patchJson("/api/attempts/{$attemptId}/answer", [
        'answer_text' => 'My short explanation',
    ])->assertOk()->json();

    expect($answer['answer']['answer_text'] ?? null)->toBe('My short explanation');

    // Submit
    $submit = $this->postJson("/api/attempts/{$attemptId}/submit")
        ->assertOk()
        ->json();

    expect($submit['status'])->toBe('completed');
});

it('404s when checkpoint is not in the given lesson', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $lessonA = Lesson::factory()->state(['type' => 'markdown'])->create();
    $lessonB = Lesson::factory()->state(['type' => 'markdown'])->create();

    $cp = Checkpoint::factory()->create([
        'lesson_id'     => $lessonB->id,
        'trigger_type'  => TriggerType::Time->value,
        'timecode_seconds' => 20,
    ]);

    $this->postJson("/api/lessons/{$lessonA->id}/checkpoints/{$cp->id}/start")
        ->assertStatus(Response::HTTP_NOT_FOUND);
});

it('prevents another user from answering or submitting your attempt', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();

    $lesson = Lesson::factory()->state(['type' => 'markdown'])->create();
    $cp = Checkpoint::factory()->create(['lesson_id' => $lesson->id, 'trigger_type' => TriggerType::Section->value, 'section_order' => 1]);

    // Owner starts
    $this->actingAs($owner);
    $attemptId = $this->postJson("/api/lessons/{$lesson->id}/checkpoints/{$cp->id}/start")
        ->assertCreated()
        ->json('id');

    // Intruder tries to answer
    $this->actingAs($intruder);
    $this->patchJson("/api/attempts/{$attemptId}/answer", ['answer_text' => 'H4x'])
        ->assertStatus(403);

    // Intruder tries to submit
    $this->postJson("/api/attempts/{$attemptId}/submit")
        ->assertStatus(403);
});
