<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $user = $this->resolveUser($request->string('role')->toString(), $request->string('login_id')->toString());

        if (! $user || $user->status !== 'active' || ! Hash::check($request->string('password')->toString(), $user->password)) {
            return back()
                ->withErrors(['login_id' => 'Invalid credentials or inactive account.'])
                ->onlyInput('role', 'login_id');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function resolveUser(string $role, string $loginId): ?User
    {
        return match ($role) {
            'student' => Student::with('user.role')
                ->where('matric_number', $loginId)
                ->first()
                ?->user,
            'lecturer' => Lecturer::with('user.role')
                ->where('nric', $loginId)
                ->first()
                ?->user,
            default => User::with('role')
                ->where(fn ($query) => $query->where('email', $loginId)->orWhere('nric', $loginId))
                ->whereHas('role', fn ($query) => $query->where('name', 'administrator'))
                ->first(),
        };
    }
}
