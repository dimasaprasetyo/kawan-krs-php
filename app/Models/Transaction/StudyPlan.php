<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyPlan extends BaseModel
{
    protected $table = 'trx_study_plans';

    protected function casts(): array
    {
        return [
            'target_semester' => 'integer',
            'target_credits' => 'integer',
            'budget_amount' => 'decimal:2',
            'total_credits' => 'integer',
            'total_cost' => 'decimal:2',
            'projected_semester_gpa' => 'decimal:2',
            'projected_total_gpa' => 'decimal:2',
            'is_final' => 'boolean',
            'finalized_at' => 'integer',
            'approved_at' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StudyPlanItem::class, 'study_plan_id');
    }

    public function getTahunAjaranAttribute(): string
    {
        return (string) $this->academic_year;
    }

    public function getTargetSksAttribute(): int
    {
        return (int) $this->target_credits;
    }

    public function getBudgetBiayaAttribute(): float
    {
        return (float) $this->budget_amount;
    }

    public function getNamaPaketAttribute(): ?string
    {
        return $this->package_name;
    }

    public function getTotalSksAttribute(): int
    {
        return (int) $this->total_credits;
    }

    public function getTotalBiayaAttribute(): float
    {
        return (float) $this->total_cost;
    }

    public function getCatatanDosenAttribute(): ?string
    {
        return $this->advisor_note;
    }

    public function getProyeksiIpSemesterAttribute(): ?float
    {
        return $this->projected_semester_gpa !== null ? (float) $this->projected_semester_gpa : null;
    }

    public function getProyeksiIpkTotalAttribute(): ?float
    {
        return $this->projected_total_gpa !== null ? (float) $this->projected_total_gpa : null;
    }
}
