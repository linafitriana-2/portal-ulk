<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);

        $search = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('name', $term)
                        ->orWhereLike('quote', $term)
                        ->orWhereLike('meta', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Testimonial::class);

        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial([
                'accent' => 'primary',
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Testimonial::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        Gate::authorize('update', $testimonial);

        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->prepareData($request, $testimonial));

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        $this->uploader->delete($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(TestimonialRequest $request, ?Testimonial $testimonial): array
    {
        $data = $request->validated();
        unset($data['photo'], $data['remove_photo']);

        $data['initials'] = filled($data['initials'] ?? null)
            ? Str::upper($data['initials'])
            : $this->initials($data['name']);

        $data['accent'] = filled($data['accent'] ?? null)
            ? $data['accent']
            : ($testimonial?->accent ?: 'primary');

        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($testimonial?->is_active ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $testimonial?->sort_order ?? 0);

        $data['photo'] = $this->uploader->replace(
            $testimonial?->photo,
            $request->file('photo'),
            'testimoni',
            $request->boolean('remove_photo')
        );

        return $data;
    }

    private function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $letters .= Str::upper(Str::substr($word, 0, 1));
            }

            if (Str::length($letters) === 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'TS';
    }
}
