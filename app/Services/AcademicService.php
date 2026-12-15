<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Transaction\GradeHistory;
use App\Services\Auth\StudentProfile\UpdateStudentProfileService;

class AcademicService
{
    /**
     * Calculate cumulative GPA and completed credits from student grade histories.
     */
    public function updateAcademicStats(User $student): array
    {
        $histories = GradeHistory::with('course')
            ->where('user_id', $student->id)
            ->get();

        $totalWeightedPoints = 0;
        $totalCredits = 0;

        foreach ($histories as $item) {
            if (! in_array(strtoupper($item->grade_letter), ['E', 'T'])) {
                $credits = $item->course ? $item->course->credits : 0;
                $totalWeightedPoints += ((float) $item->grade_point * $credits);
                $totalCredits += $credits;
            }
        }

        $gpa = $totalCredits > 0 ? round($totalWeightedPoints / $totalCredits, 2) : 0.00;

        if ($student->studentProfile) {
            app(UpdateStudentProfileService::class)->execute([
                'user_id' => $student->id,
                'gpa' => $gpa,
                'passed_credits' => $totalCredits,
            ]);
        }

        return [
            'ipk' => $gpa,
            'sks_lulus' => $totalCredits,
            'total_bobot_sks' => $totalWeightedPoints,
        ];
    }

    /**
     * Calculate projected semester GPA and cumulative GPA without mutating persisted grade history.
     */
    public function simulateGpa(User $student, array $targetCourses): array
    {
        $histories = GradeHistory::with('course')
            ->where('user_id', $student->id)
            ->get();

        $curTotalBobotSKS = 0;
        $curTotalSKS = 0;

        foreach ($histories as $item) {
            if (! in_array(strtoupper($item->grade_letter), ['E', 'T'])) {
                $credits = $item->course ? $item->course->credits : 0;
                $curTotalBobotSKS += ((float) $item->grade_point * $credits);
                $curTotalSKS += $credits;
            }
        }

        // 2. Hitung proyeksi semesteran
        $semBobotSKS = 0;
        $semTotalSKS = 0;

        $konversiBobot = [
            'A' => 4.00,
            'A-' => 3.70,
            'B+' => 3.30,
            'B' => 3.00,
            'B-' => 2.70,
            'C+' => 2.30,
            'C' => 2.00,
            'D' => 1.00,
            'E' => 0.00,
        ];

        foreach ($targetCourses as $item) {
            $sks = (int) ($item['sks'] ?? 0);
            $huruf = strtoupper($item['target_nilai'] ?? 'B');
            $bobot = $konversiBobot[$huruf] ?? 3.00;

            $semBobotSKS += ($bobot * $sks);
            $semTotalSKS += $sks;
        }

        $ipSemesterProyeksi = $semTotalSKS > 0 ? round($semBobotSKS / $semTotalSKS, 2) : 0.00;

        $grandBobotSKS = $curTotalBobotSKS + $semBobotSKS;
        $grandTotalSKS = $curTotalSKS + $semTotalSKS;
        $ipkTotalProyeksi = $grandTotalSKS > 0 ? round($grandBobotSKS / $grandTotalSKS, 2) : 0.00;

        return [
            'current_ipk' => (float) $student->ipk,
            'current_sks' => (int) $student->sks_lulus,
            'simulated_credits' => $semTotalSKS,
            'projected_semester_gpa' => $ipSemesterProyeksi,
            'projected_cumulative_gpa' => $ipkTotalProyeksi,
            'delta_gpa' => round($ipkTotalProyeksi - (float) $student->ipk, 2),
        ];
    }

    /**
     * Get student transcript grouped by semester.
     */
    public function getGroupedTranscript(User $student): array
    {
        $histories = GradeHistory::with('course')
            ->where('user_id', $student->id)
            ->orderBy('taken_semester', 'desc')
            ->get();

        $grouped = [];
        foreach ($histories as $row) {
            $sem = $row->taken_semester;
            if (! isset($grouped[$sem])) {
                $grouped[$sem] = [
                    'semester' => $sem,
                    'tahun_ajaran' => $row->academic_year,
                    'items' => [],
                    'total_sks' => 0,
                    'total_poin' => 0,
                    'ips' => 0.00,
                ];
            }

            $credits = $row->course ? $row->course->credits : 0;
            $points = (float) $row->grade_point * $credits;

            $grouped[$sem]['items'][] = [
                'id' => $row->id,
                'kode_mk' => $row->course ? $row->course->code : '-',
                'nama_mk' => $row->course ? $row->course->name : '-',
                'sks' => $credits,
                'nilai_huruf' => $row->grade_letter,
                'bobot' => number_format((float) $row->grade_point, 2),
                'status' => $row->status,
            ];

            $grouped[$sem]['total_sks'] += $credits;
            $grouped[$sem]['total_poin'] += $points;
        }

        foreach ($grouped as &$semData) {
            $semData['ips'] = $semData['total_sks'] > 0
                ? number_format($semData['total_poin'] / $semData['total_sks'], 2)
                : '0.00';
        }

        return $grouped;
    }
}
