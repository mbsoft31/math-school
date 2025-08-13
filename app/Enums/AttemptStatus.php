<?php

declare(strict_types=1);

namespace App\Enums;

enum AttemptStatus: string
{
    case Started = 'started';
    case Completed = 'completed';
    case Skipped = 'skipped';
}
