<?php

namespace App\Http\Controllers\Tenant\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DashboardActivity;
use App\Models\DashboardMetric;
use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TenantDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('tenant.dashboard', [
            'tenant' => Tenant::current() ?? abort(404),
            'user' => Auth::guard('tenant')->user(),
            'metrics' => DashboardMetric::query()->orderBy('position')->get(),
            'activities' => DashboardActivity::query()->latest('occurred_at')->limit(8)->get(),
        ]);
    }
}
