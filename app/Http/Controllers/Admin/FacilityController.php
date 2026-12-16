<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageUploader;
use App\Support\Text;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('name', $term)
                        ->orWhereLike('summary', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.form', [
            'facility' => new Facility([
                'icon' => 'building',
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Facility::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.form', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($this->prepareData($request, $facility));

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        $this->uploader->delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(FacilityRequest $request, ?Facility $facility): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image'], $data['features']);

        $slug = $data['slug'] ?? null;
        if ($slug === null || $slug === '') {
            $slug = $facility?->slug ?: UniqueSlug::generate(Facility::class, $data['name']);
        }
        $data['slug'] = $slug;

        $data['icon'] = filled($data['icon'] ?? null) ? $data['icon'] : ($facility?->icon ?: 'building');
        $data['features'] = Text::lines($request->input('features'));
        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($facility?->is_active ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $facility?->sort_order ?? 0);

        $data['image'] = $this->uploader->replace(
            $facility?->image,
            $request->file('image'),
            'fasilitas',
            $request->boolean('remove_image')
        );

        return $data;
    }
}
