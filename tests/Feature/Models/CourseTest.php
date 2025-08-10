<?php

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('has many lessons ordered by order column', function () {
    $course = Course::factory()->create();

    Lesson::factory()->create(['course_id' => $course->id, 'order' => 2]);
    Lesson::factory()->create(['course_id' => $course->id, 'order' => 1]);

    $lessons = $course->lessons()->pluck('order')->toArray();

    expect($lessons)->toBe([1, 2]);
});
