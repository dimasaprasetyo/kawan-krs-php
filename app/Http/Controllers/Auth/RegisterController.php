<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Services\Auth\RegisterUserService;
use App\Services\Master\Faculty\GetFacultyService;
use App\Services\Master\Major\GetMajorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        $faculties = app(GetFacultyService::class)->execute([])['data'];
        $majors = app(GetMajorService::class)->execute([])['data'];
        $advisors = User::withRole(Role::CODE_DOSEN)->with('userDetail')->get();

        return view('auth.register', compact('faculties', 'majors', 'advisors'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $result = app(RegisterUserService::class)->execute($request->only([
            'full_name',
            'identifier',
            'faculty_id',
            'major_id',
            'advisor_id',
            'phone_number',
            'email',
            'password',
            'password_confirmation',
        ]));

        if ($result['response_code'] !== 200) {
            return back()->withErrors([
                'email' => is_string($result['message']) ? $result['message'] : 'Pendaftaran gagal. Silakan periksa data Anda.',
            ])->withInput();
        }

        return redirect()->route('student.dashboard')->with('success', $result['message']);
    }
}
