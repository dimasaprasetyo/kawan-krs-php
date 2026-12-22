<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Services\Auth\DoLoginService;
use App\Services\Auth\DoLogoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            return $this->redirectBasedOnRole($user);
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $result = app(DoLoginService::class)->execute([
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'remember' => $request->boolean('remember'),
        ]);

        if ($result['response_code'] !== 200) {
            return back()->withErrors([
                'email' => is_string($result['message']) ? $result['message'] : 'Belum bisa masuk. Periksa email dan kata sandi, lalu coba lagi.',
            ])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = $result['data'];

        return $this->redirectBasedOnRole($user);
    }

    public function logout(Request $request): RedirectResponse
    {
        app(DoLogoutService::class)->execute([]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            Role::CODE_MAHASISWA => redirect()->route('student.dashboard'),
            Role::CODE_DOSEN => redirect()->route('advisor.dashboard'),
            Role::CODE_ADMIN => redirect()->route('admin.dashboard'),
            Role::CODE_SUPERADMIN => redirect()->route('superadmin.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
