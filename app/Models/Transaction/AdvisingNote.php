<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvisingNote extends BaseModel
{
    protected $table = 'trx_advising_notes';

    protected function casts(): array
    {
        return [
            'note_date' => 'date',
        ];
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->advisor();
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->student();
    }

    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class, 'study_plan_id');
    }

    public function getTanggalAttribute()
    {
        return $this->note_date;
    }

    public function getTopikAttribute(): string
    {
        return (string) $this->topic;
    }

    public function getCatatanAttribute(): string
    {
        return (string) $this->note;
    }

    public function getStatusPersetujuanAttribute(): ?string
    {
        return $this->approval_status;
    }
}
