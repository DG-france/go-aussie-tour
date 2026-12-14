<?php

namespace App\Support;

/** Heading of the quote pop-up, worded per tour type as on goaussietours.com. */
class QuoteTitle
{
    public static function for(?string $tourType): string
    {
        return match ($tourType) {
            'self-drive' => 'Australia Self-Drive Quote',
            'chauffeur-driven' => 'Australia Chauffeur Quote',
            'coach-tours' => 'Australia Coach Tour Quote',
            default => 'Start Your Australia Quote',
        };
    }
}
