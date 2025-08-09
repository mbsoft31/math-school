<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Section;
use App\Models\User;

class SectionPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Section $section): bool { return true; }
    public function create(User $user): bool { return true; }
    public function update(User $user, Section $section): bool { return true; }
    public function delete(User $user, Section $section): bool { return true; }
    public function restore(User $user, Section $section): bool { return true; }
    public function forceDelete(User $user, Section $section): bool { return false; }
}
