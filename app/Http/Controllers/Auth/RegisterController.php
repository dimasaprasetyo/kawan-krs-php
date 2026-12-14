<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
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

        return view('auth.register', compact('faculties', 'majors'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $result = app(RegisterUserService::class)->execute($request->only([
            'full_name',
            'identifier',
            'faculty_id',
            'major_id',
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

        return redirect()->route('mahasiswa.dashboard')->with('success', $result['message']);
    }
}
