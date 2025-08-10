<?php

use App\Models\Checkpoint;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('belongs to a lesson and a question', function () {
    $lesson = Lesson::factory()->create();
    $question = Question::factory()->create();

    $checkpoint = Checkpoint::factory()->create([
        'lesson_id' => $lesson->id,
        'question_id' => $question->id
    ]);

    expect($checkpoint->lesson->id)->toBe($lesson->id)
        ->and($checkpoint->question->id)->toBe($question->id);
});
