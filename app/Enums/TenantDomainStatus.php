<?php

namespace App\Enums;

enum TenantDomainStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Suspended = 'suspended';
}
