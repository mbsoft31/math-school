<?php

use App\Models\Lesson;
use App\Models\Course;
use App\Models\Section;
use App\Models\Checkpoint;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('belongs to a course', function () {
    $course = Course::factory()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);

    expect($lesson->course->id)->toBe($course->id);
});

it('has many sections and checkpoints', function () {
    $lesson = Lesson::factory()->create();

    Section::factory()->count(2)->create(['lesson_id' => $lesson->id]);
    Checkpoint::factory()->count(3)->create(['lesson_id' => $lesson->id]);

    expect($lesson->sections)->toHaveCount(2)
        ->and($lesson->checkpoints)->toHaveCount(3);
});
