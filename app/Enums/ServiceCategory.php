<?php

namespace App\Enums;

enum ServiceCategory: string
{
    case Websites = 'websites';
    case Applications = 'applications';
    case Ecommerce = 'ecommerce';
    case Hosting = 'hosting';
    case Maintenance = 'maintenance';
    case Support = 'support';
    case Integrations = 'integrations';
    case Portals = 'portals';
    case InternalSystems = 'internal_systems';

    public function label(): string
    {
        return match ($this) {
            self::Websites => 'Business Websites',
            self::Applications => 'Custom Applications',
            self::Ecommerce => 'Ecommerce',
            self::Hosting => 'Managed Hosting',
            self::Maintenance => 'Maintenance',
            self::Support => 'Application Support',
            self::Integrations => 'API Integrations',
            self::Portals => 'Customer Portals',
            self::InternalSystems => 'Internal Systems',
        };
    }
}
