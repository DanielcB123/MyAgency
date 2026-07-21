<?php

namespace App\Enums;

enum ProjectTimeline: string
{
    case Asap = 'asap';
    case OneToTwoMonths = '1_2_months';
    case ThreeToFourMonths = '3_4_months';
    case SixPlusMonths = '6_plus_months';

    public function label(): string
    {
        return match ($this) {
            self::Asap => 'As soon as possible',
            self::OneToTwoMonths => '1-2 months',
            self::ThreeToFourMonths => '3-4 months',
            self::SixPlusMonths => '6+ months',
        };
    }
}
