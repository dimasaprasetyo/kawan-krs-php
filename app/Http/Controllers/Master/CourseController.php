<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreCourseRequest;
use App\Http\Requests\Master\UpdateCourseRequest;
use App\Http\Resources\Master\CourseResource;
use App\Models\Master\Course;
use App\Services\Master\Course\GetCourseService;
use App\Services\Master\CreateCourseService;
use App\Services\Master\EditCourseService;
use App\Services\Master\RemoveCourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function apiIndex(Request $request): AnonymousResourceCollection
    {
        $result = app(GetCourseService::class)->execute([
            'search' => $request->get('search'),
            'semester' => $request->get('semester'),
            'status' => $request->get('status'),
            'paginate' => 10,
        ]);

        return CourseResource::collection($result['data']);
    }

    public function index(Request $request): View
    {
        $admin = Auth::user();
        $search = $request->get('search');
        $semesterFilter = $request->get('semester');
        $statusFilter = $request->get('status');

        $result = app(GetCourseService::class)->execute([
            'search' => $search,
            'semester' => $semesterFilter,
            'status' => $statusFilter,
            'paginate' => 10,
        ]);

        $mataKuliahList = $result['data'];
        $totalMk = Course::count();

        return view('admin.mata_kuliah', compact(
            'admin',
            'mataKuliahList',
            'totalMk',
            'search',
            'semesterFilter',
            'statusFilter'
        ));
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $result = app(CreateCourseService::class)->execute($request->validated());

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Mata kuliah belum tersimpan. Periksa data, lalu coba lagi.'])->withInput();
        }

        return back()->with('success', $result['message']);
    }

    public function update(UpdateCourseRequest $request, int $id): RedirectResponse
    {
        $result = app(EditCourseService::class)->execute(array_merge($request->validated(), [
            'id' => $id,
        ]));

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Perubahan mata kuliah belum tersimpan. Periksa data, lalu coba lagi.'])->withInput();
        }

        return back()->with('success', $result['message']);
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = app(RemoveCourseService::class)->execute(['id' => $id]);

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['code' => is_string($result['message']) ? $result['message'] : 'Mata kuliah belum terhapus. Muat ulang daftar, lalu coba lagi.']);
        }

        return back()->with('success', $result['message']);
    }
}
