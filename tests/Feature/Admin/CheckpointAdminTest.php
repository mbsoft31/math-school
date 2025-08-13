<?php

declare(strict_types=1);

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('requires sanctum auth for admin checkpoint create', function (): void {
    $lesson = Lesson::factory()->create();

    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'     => $lesson->id,
        'trigger_type'  => 'time',
        'timecode_seconds' => 30,
    ])->assertUnauthorized();

    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'        => $lesson->id,
        'trigger_type'     => 'time',
        'timecode_seconds' => 30,
        'required'         => true,
    ])->assertCreated()->assertJsonPath('trigger_type', 'time');
});

it('validates cross-field rules for section-triggered checkpoint', function (): void {
    Sanctum::actingAs(User::factory()->create());
    $lesson = Lesson::factory()->create();

    // Missing section_order
    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'    => $lesson->id,
        'trigger_type' => 'section',
    ])->assertUnprocessable();

    // OK with section_order
    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'    => $lesson->id,
        'trigger_type' => 'section',
        'section_order'=> 1,
    ])->assertCreated();
});

it('enforces unique (lesson_id, trigger_type=section, section_order)', function (): void {
    Sanctum::actingAs(User::factory()->create());
    $lesson = Lesson::factory()->create();

    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'    => $lesson->id,
        'trigger_type' => 'section',
        'section_order'=> 2,
    ])->assertCreated();

    $this->postJson('/api/admin/checkpoints', [
        'lesson_id'    => $lesson->id,
        'trigger_type' => 'section',
        'section_order'=> 2,
    ])->assertUnprocessable();
});
