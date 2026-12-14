<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\Master\Course;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeHistory extends BaseModel
{
    protected $table = 'trx_grade_histories';

    protected function casts(): array
    {
        return [
            'taken_semester' => 'integer',
            'grade_point' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->course();
    }

    /*
     |--------------------------------------------------------------------------
     | Convenience Accessors (compatibility with existing Blade templates)
     |--------------------------------------------------------------------------
     */

    public function getSemesterAmbilAttribute(): int
    {
        return (int) $this->taken_semester;
    }

    public function getTahunAjaranAttribute(): string
    {
        return (string) $this->academic_year;
    }

    public function getNilaiHurufAttribute(): string
    {
        return (string) $this->grade_letter;
    }

    public function getBobotAttribute(): float
    {
        return (float) $this->grade_point;
    }
}
