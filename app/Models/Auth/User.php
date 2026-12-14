<?php

namespace App\Models\Auth;

use App\Models\Transaction\AdvisingNote;
use App\Models\Transaction\GradeHistory;
use App\Models\Transaction\StudyPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $table = 'auth_users';

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $with = [
        'userDetail.role',
        'userDetail.faculty',
        'userDetail.major',
        'studentProfile',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function (Builder $builder): void {
            $builder->whereNull('auth_users.deleted_at');
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'integer',
            'is_active' => 'integer',
            'version' => 'integer',
            'created_at' => 'integer',
            'updated_at' => 'integer',
            'deleted_at' => 'integer',
        ];
    }

    public function userDetail(): HasOne
    {
        return $this->hasOne(UserDetail::class, 'user_id');
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function adviseeProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class, 'advisor_id');
    }

    public function mahasiswaBimbingan(): HasManyThrough
    {
        return $this->hasManyThrough(
            self::class,
            StudentProfile::class,
            'advisor_id',
            'id',
            'id',
            'user_id'
        );
    }

    public function riwayatNilai(): HasMany
    {
        return $this->hasMany(GradeHistory::class, 'user_id');
    }

    public function rencanaStudi(): HasMany
    {
        return $this->hasMany(StudyPlan::class, 'user_id');
    }

    public function catatanBimbingan(): HasMany
    {
        return $this->hasMany(AdvisingNote::class, 'student_id');
    }

    public function scopeWithRole(Builder $query, string|array $roles): Builder
    {
        $codes = (array) $roles;

        return $query->whereHas('userDetail.role', function (Builder $q) use ($codes): void {
            $q->whereIn('code', $codes);
        });
    }

    public function hasRole(string|array $roles): bool
    {
        $currentRole = $this->userDetail?->role?->code;

        return $currentRole !== null && in_array($currentRole, (array) $roles, true);
    }

    public function isMahasiswa(): bool
    {
        return $this->hasRole(Role::CODE_MAHASISWA);
    }

    public function isDosen(): bool
    {
        return $this->hasRole(Role::CODE_DOSEN);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole([Role::CODE_ADMIN, Role::CODE_SUPERADMIN]);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Role::CODE_SUPERADMIN);
    }

    /*
     |--------------------------------------------------------------------------
     | Convenience Accessors (bridging normalized auth_user_details & auth_student_profiles)
     |--------------------------------------------------------------------------
     */

    public function getNameAttribute(): string
    {
        return $this->userDetail?->full_name ?? $this->email;
    }

    public function getRoleAttribute(): ?string
    {
        return $this->userDetail?->role?->code;
    }

    public function getIdentifierAttribute(): ?string
    {
        return $this->userDetail?->identifier;
    }

    public function getFacultyAttribute(): ?string
    {
        return $this->userDetail?->faculty?->name;
    }

    public function getMajorAttribute(): ?string
    {
        return $this->userDetail?->major?->name;
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->userDetail?->phone_number;
    }

    public function getDosenPaIdAttribute(): ?int
    {
        return $this->studentProfile?->advisor_id;
    }

    public function getDosenPAAttribute(): ?self
    {
        return $this->studentProfile?->advisor;
    }

    public function getCohortAttribute(): ?string
    {
        return $this->studentProfile?->cohort;
    }

    public function getCurrentSemesterAttribute(): int
    {
        return (int) ($this->studentProfile?->current_semester ?? 1);
    }

    public function getIpkAttribute(): float
    {
        return (float) ($this->studentProfile?->gpa ?? 0.00);
    }

    public function getSksLulusAttribute(): int
    {
        return (int) ($this->studentProfile?->passed_credits ?? 0);
    }

    public function getSksTargetAttribute(): int
    {
        return (int) ($this->studentProfile?->target_credits ?? 144);
    }

    public function getBebanSksAktifAttribute(): int
    {
        return (int) ($this->studentProfile?->active_credits ?? 0);
    }

    public function getStatusAkademikAttribute(): ?string
    {
        return $this->studentProfile?->academic_status ?? $this->userDetail?->role?->name;
    }

    public function getProspekKelulusanAttribute(): ?string
    {
        return $this->studentProfile?->graduation_prospect;
    }

    public function getTrackAttribute(): ?string
    {
        return $this->studentProfile?->track;
    }

    public function getToeflScoreAttribute(): ?int
    {
        return $this->studentProfile?->toefl_score;
    }
}
