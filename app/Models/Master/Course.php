<?php

namespace App\Models\Master;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends BaseModel
{
    protected $table = 'mst_courses';

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
            'recommended_semester' => 'integer',
        ];
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'mst_course_prerequisites',
            'course_id',
            'prerequisite_course_id'
        )->withPivot('min_grade');
    }

    public function requiredBy(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'mst_course_prerequisites',
            'prerequisite_course_id',
            'course_id'
        )->withPivot('min_grade');
    }

    public function prasyarat(): BelongsToMany
    {
        return $this->prerequisites();
    }

    /*
     |--------------------------------------------------------------------------
     | Convenience Accessors (compatibility during phased migration)
     |--------------------------------------------------------------------------
     */

    public function getKodeMkAttribute(): string
    {
        return (string) $this->code;
    }

    public function getNamaMkAttribute(): string
    {
        return (string) $this->name;
    }

    public function getSksAttribute(): int
    {
        return (int) $this->credits;
    }

    public function getSemesterDefaultAttribute(): int
    {
        return (int) $this->recommended_semester;
    }

    public function getKategoriAttribute(): ?string
    {
        return $this->category;
    }

    public function getTipeAttribute(): ?string
    {
        return $this->type;
    }

    public function getDeskripsiAttribute(): ?string
    {
        return $this->description;
    }

    public function getJadwalDefaultAttribute(): ?string
    {
        return $this->default_schedule;
    }

    public function getRuanganDefaultAttribute(): ?string
    {
        return $this->default_room;
    }
}
