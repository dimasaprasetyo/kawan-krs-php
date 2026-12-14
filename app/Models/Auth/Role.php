<?php

namespace App\Models\Auth;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends BaseModel
{
    protected $table = 'auth_roles';

    public const CODE_MAHASISWA = 'mahasiswa';

    public const CODE_DOSEN = 'dosen';

    public const CODE_ADMIN = 'admin';

    public const CODE_SUPERADMIN = 'superadmin';

    public function userDetails(): HasMany
    {
        return $this->hasMany(UserDetail::class, 'role_id');
    }
}
