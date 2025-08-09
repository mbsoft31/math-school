<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Checkpoint;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Policies\CheckpointPolicy;
use App\Policies\CoursePolicy;
use App\Policies\LessonPolicy;
use App\Policies\SectionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Course::class     => CoursePolicy::class,
        Lesson::class     => LessonPolicy::class,
        Section::class    => SectionPolicy::class,
        Checkpoint::class => CheckpointPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
