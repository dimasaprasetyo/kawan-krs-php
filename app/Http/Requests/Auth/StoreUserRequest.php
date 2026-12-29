<?php

namespace App\Http\Requests\Auth;

use App\Models\Auth\User;
use App\Models\Auth\UserDetail;
use App\Rules\UniqueData;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', new UniqueData(new User)],
            'identifier' => ['required', 'string', 'max:50', new UniqueData(new UserDetail)],
            'role' => ['required', 'string', 'in:mahasiswa,dosen,admin,superadmin'],
            'cohort' => ['nullable', 'string', 'max:10'],
            'advisor_id' => ['nullable', 'integer', 'exists:auth_users,id'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }
}
