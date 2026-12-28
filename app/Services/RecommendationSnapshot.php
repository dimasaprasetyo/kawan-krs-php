<?php

namespace App\Services;

use App\Models\Auth\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RecommendationSnapshot
{
    private const SESSION_KEY = 'recommendation_snapshots';

    private const TTL_MINUTES = 30;

    public function store(Session $session, User $student, array $recommendation, string $mode, ?string $focusPreference): string
    {
        $now = now();
        $snapshots = $session->get(self::SESSION_KEY);
        $snapshots = is_array($snapshots) ? array_filter(
            $snapshots,
            fn (mixed $snapshot): bool => $this->isCurrent($snapshot, $now->timestamp)
        ) : [];

        $id = (string) Str::uuid();
        $snapshots[$id] = [
            'student_id' => $student->id,
            'expires_at' => $now->addMinutes(self::TTL_MINUTES)->timestamp,
            'target_semester' => $recommendation['target_semester'],
            'target_sks' => $recommendation['target_sks'],
            'budget' => $recommendation['budget'],
            'mode' => $mode,
            'focus_preference' => $focusPreference,
            'engine' => $recommendation['engine'],
            'packages' => $recommendation['packages'],
        ];
        $session->put(self::SESSION_KEY, $snapshots);

        return $id;
    }

    /**
     * @return array{target_semester: int, target_sks: int, budget: float, package: array}|null
     */
    public function select(Session $session, User $student, string $id, string $code): ?array
    {
        $snapshot = $session->get(self::SESSION_KEY.'.'.$id);
        if (! $this->isCurrent($snapshot, now()->timestamp) || ($snapshot['student_id'] ?? null) !== $student->id) {
            return null;
        }

        $packages = $snapshot['packages'] ?? null;
        $selection = [
            'target_semester' => $snapshot['target_semester'] ?? null,
            'target_sks' => $snapshot['target_sks'] ?? null,
            'budget' => $snapshot['budget'] ?? null,
            'package' => is_array($packages) ? ($packages[$code] ?? null) : null,
        ];
        $validator = Validator::make($selection, [
            'target_semester' => ['required', 'integer', 'between:1,14'],
            'target_sks' => ['required', 'integer', 'between:1,24'],
            'budget' => ['required', 'numeric', 'between:0,9999999999.99'],
            'package' => ['required', 'array'],
            'package.title' => ['required', 'string', 'max:255'],
            'package.total_sks' => ['required', 'integer', 'min:0'],
            'package.total_biaya' => ['required', 'numeric', 'between:0,9999999999.99'],
            'package.courses' => ['present', 'array', 'list'],
            'package.courses.*.id' => ['required', 'integer', 'min:1', 'distinct'],
        ]);

        return $validator->passes() ? $selection : null;
    }

    private function isCurrent(mixed $snapshot, int $timestamp): bool
    {
        return is_array($snapshot)
            && is_int($snapshot['expires_at'] ?? null)
            && $snapshot['expires_at'] > $timestamp;
    }
}
