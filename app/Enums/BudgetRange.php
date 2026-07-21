<?php

namespace App\Enums;

enum BudgetRange: string
{
    case Under5k = 'under_5k';
    case From5kTo15k = '5k_15k';
    case From15kTo30k = '15k_30k';
    case From30kTo60k = '30k_60k';
    case Over60k = '60k_plus';

    public function label(): string
    {
        return match ($this) {
            self::Under5k => 'Under $5k',
            self::From5kTo15k => '$5k-$15k',
            self::From15kTo30k => '$15k-$30k',
            self::From30kTo60k => '$30k-$60k',
            self::Over60k => '$60k+',
        };
    }
}
