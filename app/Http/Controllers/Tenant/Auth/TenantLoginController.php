<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\Auth\TenantLoginRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TenantLoginController extends Controller
{
    public function create(): View
    {
        return view('tenant.auth.login', [
            'tenant' => Tenant::current() ?? abort(404),
        ]);
    }

    public function store(TenantLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => strtolower($request->string('email')->toString()),
            'password' => $request->string('password')->toString(),
            'status' => UserStatus::Active->value,
        ];

        if (! Auth::guard('tenant')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'The supplied credentials are not valid for this application.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tenant.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('tenant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login');
    }
}
