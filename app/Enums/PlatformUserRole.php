<?php

namespace App\Enums;

enum PlatformUserRole: string
{
    case SuperAdmin = 'super_admin';
    case AgencyStaff = 'agency_staff';
    case ClientOwner = 'client_owner';
    case ClientRepresentative = 'client_representative';
}
