<?php

namespace App\Models\Master;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TuitionRate extends BaseModel
{
    protected $table = 'mst_tuition_rates';

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'credit_fee' => 'decimal:2',
            'fixed_fee' => 'decimal:2',
        ];
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    /*
     |--------------------------------------------------------------------------
     | Convenience Accessors (compatibility during phased migration)
     |--------------------------------------------------------------------------
     */

    public function getKodeTarifAttribute(): string
    {
        return (string) $this->code;
    }

    public function getNamaSkemaAttribute(): string
    {
        return (string) $this->scheme_name;
    }

    public function getDeskripsiAttribute(): ?string
    {
        return $this->description;
    }

    public function getAngkatanAttribute(): string
    {
        return (string) $this->cohort;
    }

    public function getTahunAjaranAttribute(): string
    {
        return (string) $this->academic_year;
    }

    public function getTarifPerSksAttribute(): float
    {
        return (float) $this->credit_fee;
    }
}
