<?php

declare(strict_types=1);

namespace App\Enums;

enum TriggerType: string
{
    case Time = 'time';
    case Section = 'section';
}
