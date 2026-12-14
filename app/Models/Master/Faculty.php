<?php

namespace App\Models\Master;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends BaseModel
{
    protected $table = 'mst_faculties';

    public function majors(): HasMany
    {
        return $this->hasMany(Major::class, 'faculty_id');
    }
}
