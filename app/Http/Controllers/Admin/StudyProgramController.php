<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('name', $term)
                        ->orWhereLike('faculty', $term)
                        ->orWhereLike('accreditation', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.form', [
            'program' => new StudyProgram([
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        Gate::authorize('update', $program);

        return view('admin.study-programs.form', [
            'program' => $program,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $program->update($this->prepareData($request, $program));

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        Gate::authorize('delete', $program);

        $program->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(StudyProgramRequest $request, ?StudyProgram $program): array
    {
        $data = $request->validated();

        $slug = $data['slug'] ?? null;
        if ($slug === null || $slug === '') {
            $slug = $program?->slug ?: UniqueSlug::generate(StudyProgram::class, $data['name']);
        }
        $data['slug'] = $slug;

        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($program?->is_active ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $program?->sort_order ?? 0);

        return $data;
    }
}
