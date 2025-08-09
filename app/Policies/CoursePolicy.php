<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

/**
 * Course authorization policy (stub).
 */
class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Course $course): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Course $course): bool
    {
        // Example author-gate; adjust to your auth model/roles.
        return $user->id === $course->author_id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->id === $course->author_id;
    }

    public function restore(User $user, Course $course): bool
    {
        return $user->id === $course->author_id;
    }

    public function forceDelete(User $user, Course $course): bool
    {
        return false;
    }
}
