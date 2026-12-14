<?php

namespace App\Models\Transaction;

use App\Models\Master\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyPlanItem extends Model
{
    public $timestamps = false;

    protected $table = 'trx_study_plan_items';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'target_point' => 'decimal:2',
        ];
    }

    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class, 'study_plan_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->course();
    }

    public function getTargetNilaiAttribute(): ?string
    {
        return $this->target_grade;
    }

    public function getTargetBobotAttribute(): float
    {
        return (float) $this->target_point;
    }

    public function getStatusPrasyaratAttribute(): string
    {
        return (string) $this->prerequisite_status;
    }
}
