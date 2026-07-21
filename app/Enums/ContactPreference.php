<?php

namespace App\Enums;

enum ContactPreference: string
{
    case Email = 'email';
    case Phone = 'phone';
    case Video = 'video';
    case NoPreference = 'no_preference';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'Email',
            self::Phone => 'Phone',
            self::Video => 'Video call',
            self::NoPreference => 'No preference',
        };
    }
}
