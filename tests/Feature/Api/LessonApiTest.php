<?php

use App\Models\Lesson;
use App\Models\Section;
use App\Models\Checkpoint;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns lesson with sections and checkpoints', function () {
    $lesson = Lesson::factory()
        ->has(Section::factory()->count(2))
        ->has(Checkpoint::factory()->count(2))
        ->create();

    $response = $this->getJson("/api/lessons/{$lesson->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'sections' => [['id', 'title', 'body']],
                'checkpoints' => [['id', 'lesson_id']]
            ]
        ]);
});

it('returns specific section of a lesson', function () {
    $lesson = Lesson::factory()
        ->has(Section::factory()->count(2))
        ->create();

    $section = $lesson->sections->first();

    $response = $this->getJson("/api/lessons/{$lesson->id}/sections/{$section->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => ['id', 'title', 'body']
        ]);
});
