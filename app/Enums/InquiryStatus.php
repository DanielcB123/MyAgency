<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case New = 'new';
    case Reviewing = 'reviewing';
    case Qualified = 'qualified';
    case Proposal = 'proposal';
    case Won = 'won';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Reviewing => 'Reviewing',
            self::Qualified => 'Qualified',
            self::Proposal => 'Proposal',
            self::Won => 'Won',
            self::Lost => 'Lost',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'teal',
            self::Reviewing => 'blue',
            self::Qualified => 'aqua',
            self::Proposal => 'violet',
            self::Won => 'lime',
            self::Lost => 'coral',
        };
    }
}
