<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Lesson content type.
 */
enum LessonType: string
{
    case Video = 'video';
    case Pdf = 'pdf';
    case Markdown = 'markdown';
}
