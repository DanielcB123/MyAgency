<?php

namespace App\Enums;

enum ProjectType: string
{
    case Website = 'website';
    case Application = 'application';
    case Ecommerce = 'ecommerce';
    case Portal = 'portal';
    case InternalSystem = 'internal_system';
    case Pwa = 'pwa';
    case Integration = 'integration';

    public function label(): string
    {
        return match ($this) {
            self::Website => 'Business Website',
            self::Application => 'Custom Application',
            self::Ecommerce => 'Ecommerce',
            self::Portal => 'Customer Portal',
            self::InternalSystem => 'Internal System',
            self::Pwa => 'Progressive Web App',
            self::Integration => 'API Integration',
        };
    }
}
