<?php

use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('belongs to a lesson', function () {
    $lesson = Lesson::factory()->create();
    $section = Section::factory()->create(['lesson_id' => $lesson->id]);

    expect($section->lesson->id)->toBe($lesson->id);
});
