<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        $search = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('title', $term)
                        ->orWhereLike('badge', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return view('admin.hero-slides.form', [
            'slide' => new HeroSlide([
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request, null);

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slider berhasil ditambahkan.');
    }

    public function edit(HeroSlide $slide): View
    {
        Gate::authorize('update', $slide);

        return view('admin.hero-slides.form', [
            'slide' => $slide,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $slide): RedirectResponse
    {
        $slide->update($this->prepareData($request, $slide));

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        Gate::authorize('delete', $slide);

        $this->uploader->delete($slide->image);
        $slide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slider berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(HeroSlideRequest $request, ?HeroSlide $slide): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($slide?->is_active ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $slide?->sort_order ?? 0);

        $path = $this->uploader->replace(
            $slide?->image,
            $request->file('image'),
            'hero-slides',
            $request->boolean('remove_image')
        );

        $data['image'] = $path ?: 'images/hero-campus-main.svg';

        return $data;
    }
}
