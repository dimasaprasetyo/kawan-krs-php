<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\RiwayatNilai;
use App\Services\Auth\StudentProfile\UpdateStudentProfileService;

class AcademicService
{
    /**
     * Hitung IPK dan SKS Selesai berdasarkan riwayat nilai mahasiswa.
     * Mengimplementasikan Algoritma #1 dari DPPL halaman 36.
     */
    public function updateAkademikStat(User $mahasiswa): array
    {
        $riwayat = RiwayatNilai::with('mataKuliah')
            ->where('user_id', $mahasiswa->id)
            ->get();

        $totalBobotSKS = 0;
        $totalSKS = 0;

        foreach ($riwayat as $item) {
            // Abaikan nilai 'E' atau 'T' untuk kelulusan
            if (! in_array(strtoupper($item->nilai_huruf), ['E', 'T'])) {
                $sks = $item->mataKuliah ? $item->mataKuliah->sks : 0;
                $poin = (float) $item->bobot * $sks;

                $totalBobotSKS += $poin;
                $totalSKS += $sks;
            }
        }

        $gpa = $totalSKS > 0 ? round($totalBobotSKS / $totalSKS, 2) : 0.00;

        if ($mahasiswa->studentProfile) {
            app(UpdateStudentProfileService::class)->execute([
                'user_id' => $mahasiswa->id,
                'gpa' => $gpa,
                'passed_credits' => $totalSKS,
            ]);
        }

        return [
            'ipk' => $gpa,
            'sks_lulus' => $totalSKS,
            'total_bobot_sks' => $totalBobotSKS,
        ];
    }

    /**
     * Simulasi IPK Proyeksi (UC-08 / KF-07).
     * Menghitung proyeksi IPS semesteran dan IPK Total berdasarkan target nilai huruf
     * TANPA mengubah data riwayat asli di database.
     */
    public function hitungSimulasiIPK(User $mahasiswa, array $targetMataKuliah): array
    {
        // 1. Ambil data asli saat ini
        $riwayat = RiwayatNilai::with('mataKuliah')
            ->where('user_id', $mahasiswa->id)
            ->get();

        $curTotalBobotSKS = 0;
        $curTotalSKS = 0;

        foreach ($riwayat as $item) {
            if (! in_array(strtoupper($item->nilai_huruf), ['E', 'T'])) {
                $sks = $item->mataKuliah ? $item->mataKuliah->sks : 0;
                $curTotalBobotSKS += ((float) $item->bobot * $sks);
                $curTotalSKS += $sks;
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

        foreach ($targetMataKuliah as $item) {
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
            'current_ipk' => (float) $mahasiswa->ipk,
            'current_sks' => (int) $mahasiswa->sks_lulus,
            'simulasi_sks_semester' => $semTotalSKS,
            'ip_semester_proyeksi' => $ipSemesterProyeksi,
            'ipk_total_proyeksi' => $ipkTotalProyeksi,
            'delta_ipk' => round($ipkTotalProyeksi - (float) $mahasiswa->ipk, 2),
        ];
    }

    /**
     * Ambil rincian transkrip per semester untuk tampilan accordion.
     */
    public function getTranskripGrouped(User $mahasiswa): array
    {
        $riwayat = RiwayatNilai::with('course')
            ->where('user_id', $mahasiswa->id)
            ->orderBy('taken_semester', 'desc')
            ->get();

        $grouped = [];
        foreach ($riwayat as $row) {
            $sem = $row->semester_ambil;
            if (! isset($grouped[$sem])) {
                $grouped[$sem] = [
                    'semester' => $sem,
                    'tahun_ajaran' => $row->tahun_ajaran,
                    'items' => [],
                    'total_sks' => 0,
                    'total_poin' => 0,
                    'ips' => 0.00,
                ];
            }

            $sks = $row->mataKuliah ? $row->mataKuliah->sks : 0;
            $poin = (float) $row->bobot * $sks;

            $grouped[$sem]['items'][] = [
                'id' => $row->id,
                'kode_mk' => $row->mataKuliah ? $row->mataKuliah->kode_mk : '-',
                'nama_mk' => $row->mataKuliah ? $row->mataKuliah->nama_mk : '-',
                'sks' => $sks,
                'nilai_huruf' => $row->nilai_huruf,
                'bobot' => number_format((float) $row->bobot, 2),
                'status' => $row->status,
            ];

            $grouped[$sem]['total_sks'] += $sks;
            $grouped[$sem]['total_poin'] += $poin;
        }

        foreach ($grouped as &$semData) {
            $semData['ips'] = $semData['total_sks'] > 0
                ? number_format($semData['total_poin'] / $semData['total_sks'], 2)
                : '0.00';
        }

        return $grouped;
    }
}
