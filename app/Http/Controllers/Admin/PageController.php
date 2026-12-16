<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\ImageUploader;
use App\Support\Text;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Page::class);

        $search = trim((string) $request->query('q', ''));

        $pages = Page::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('title', $term)
                        ->orWhereLike('slug', $term)
                        ->orWhereLike('subtitle', $term);
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Page::class);

        return view('admin.pages.form', [
            'page' => new Page(['is_published' => true]),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        Page::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);

        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->update($this->prepareData($request, $page));

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('delete', $page);

        $this->uploader->delete($page->image);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(PageRequest $request, ?Page $page): array
    {
        $data = $request->validated();

        $slug = $data['slug'] ?? null;
        if ($slug === null || $slug === '') {
            $slug = $page?->slug ?: UniqueSlug::generate(Page::class, $data['title']);
        }
        $data['slug'] = $slug;

        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : ($page?->is_published ?? true);

        $data['image'] = $this->uploader->replace(
            $page?->image,
            $request->file('image'),
            'pages',
            $request->boolean('remove_image')
        );

        $content = is_array($page?->content) ? $page->content : [];

        if (array_key_exists('paragraphs', $data)) {
            $content['paragraphs'] = Text::lines($request->input('paragraphs'));
        }
        if (array_key_exists('facts', $data)) {
            $content['facts'] = Text::pairs($request->input('facts'));
        }
        if (array_key_exists('stats', $data)) {
            $content['stats'] = array_map(
                fn (array $pair): array => ['value' => $pair['value'], 'label' => $pair['label']],
                Text::pairs($request->input('stats'))
            );
        }
        if ($request->exists('greeting_title')) {
            $content['greeting_title'] = (string) $request->input('greeting_title');
        }
        if ($request->exists('rector_name')) {
            $content['name'] = (string) $request->input('rector_name');
        }
        if ($request->exists('rector_role')) {
            $content['role'] = (string) $request->input('rector_role');
        }
        if ($request->exists('quote')) {
            $content['quote'] = (string) $request->input('quote');
        }
        if ($request->exists('vision')) {
            $content['vision'] = (string) $request->input('vision');
        }
        if (array_key_exists('missions', $data)) {
            $content['missions'] = Text::lines($request->input('missions'));
        }

        $data['content'] = $content;

        unset(
            $data['remove_image'],
            $data['paragraphs'],
            $data['facts'],
            $data['stats'],
            $data['greeting_title'],
            $data['rector_name'],
            $data['rector_role'],
            $data['quote'],
            $data['vision'],
            $data['missions']
        );

        return $data;
    }
}
