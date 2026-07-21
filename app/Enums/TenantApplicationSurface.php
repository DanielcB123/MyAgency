<?php

namespace App\Enums;

enum TenantApplicationSurface: string
{
    case Marketing = 'marketing';
    case Operations = 'operations';
    case Admin = 'admin';
    case CustomerPortal = 'customer_portal';
    case Preview = 'preview';
}
