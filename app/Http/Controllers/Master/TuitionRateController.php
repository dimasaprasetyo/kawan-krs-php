<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreTuitionRateRequest;
use App\Http\Requests\Master\UpdateTuitionRateRequest;
use App\Http\Resources\Master\TuitionRateResource;
use App\Models\Master\TuitionRate;
use App\Services\Master\CreateTuitionRateService;
use App\Services\Master\EditTuitionRateService;
use App\Services\Master\RemoveTuitionRateService;
use App\Services\Master\TuitionRate\GetTuitionRateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TuitionRateController extends Controller
{
    public function apiIndex(Request $request): AnonymousResourceCollection
    {
        $result = app(GetTuitionRateService::class)->execute([
            'search' => $request->get('search'),
            'cohort' => $request->get('angkatan'),
            'academic_year' => $request->get('tahun_ajaran'),
            'paginate' => 10,
        ]);

        return TuitionRateResource::collection($result['data']);
    }

    public function index(Request $request): View
    {
        $admin = Auth::user();
        $search = $request->get('search');
        $angkatanFilter = $request->get('angkatan');
        $tahunFilter = $request->get('tahun_ajaran');

        $result = app(GetTuitionRateService::class)->execute([
            'search' => $search,
            'cohort' => $angkatanFilter,
            'academic_year' => $tahunFilter,
            'paginate' => 10,
        ]);

        $tarifList = $result['data'];
        $totalTarif = TuitionRate::count();

        return view('admin.biaya_semester', compact(
            'admin',
            'tarifList',
            'totalTarif',
            'search',
            'angkatanFilter',
            'tahunFilter'
        ));
    }

    public function store(StoreTuitionRateRequest $request): RedirectResponse
    {
        $result = app(CreateTuitionRateService::class)->execute($request->validated());

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Tarif belum tersimpan. Periksa data, lalu coba lagi.'])->withInput();
        }

        return back()->with('success', $result['message']);
    }

    public function update(UpdateTuitionRateRequest $request, int $id): RedirectResponse
    {
        $result = app(EditTuitionRateService::class)->execute(array_merge($request->validated(), [
            'id' => $id,
        ]));

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Perubahan tarif belum tersimpan. Periksa data, lalu coba lagi.'])->withInput();
        }

        return back()->with('success', $result['message']);
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = app(RemoveTuitionRateService::class)->execute(['id' => $id]);

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Tarif belum terhapus. Muat ulang daftar, lalu coba lagi.']);
        }

        return back()->with('success', $result['message']);
    }
}
