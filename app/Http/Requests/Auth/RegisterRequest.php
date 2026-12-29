<?php

namespace App\Http\Requests\Auth;

use App\Models\Auth\User;
use App\Models\Auth\UserDetail;
use App\Rules\UniqueData;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'identifier' => ['required', 'string', 'max:50', new UniqueData(new UserDetail)],
            'faculty_id' => ['nullable', 'integer', 'exists:mst_faculties,id'],
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'advisor_id' => ['nullable', 'integer', 'exists:auth_users,id'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:255', new UniqueData(new User)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
