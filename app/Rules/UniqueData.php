<?php

namespace App\Rules;

use App\Models\BaseModel;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueData implements ValidationRule
{
    public function __construct(
        protected Model|BaseModel|string $table,
        protected ?string $column = null,
        protected int|string|null $identifier = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $columnToCheck = $this->column ?? $attribute;

        if ($this->table instanceof Model || $this->table instanceof BaseModel) {
            $query = $this->table->newQuery();
        } else {
            $query = DB::table($this->table);
        }

        $query->where($columnToCheck, $value)->whereNull('deleted_at');

        if ($this->identifier !== null) {
            if (is_string($this->identifier) && Str::isUuid($this->identifier)) {
                $query->where('uuid', '!=', $this->identifier);
            } else {
                $query->where('id', '!=', $this->identifier);
            }
        }

        if ($query->exists()) {
            $fail(':Attribute sudah digunakan. Gunakan yang lain.');
        }
    }
}
