<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\ImageUploader;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

abstract class PostController extends Controller
{
    public function __construct(protected readonly ImageUploader $uploader)
    {
    }

    abstract protected function postType(): string;

    abstract protected function routeName(): string;

    abstract protected function viewPath(): string;

    abstract protected function uploadFolder(): string;

    abstract protected function label(): string;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $posts = Post::query()
            ->where('type', $this->postType())
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('title', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('author', $term)
                        ->orWhereLike('category', $term);
                });
            })
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view($this->viewPath().'.index', [
            'posts' => $posts,
            'search' => $search,
            'status' => $status,
            'label' => $this->label(),
            'routePrefix' => $this->routeName(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view($this->viewPath().'.form', [
            'post' => new Post([
                'type' => $this->postType(),
                'published_at' => now(),
                'is_published' => true,
                'variant' => 'neutral',
                'badge' => $this->postType() === Post::TYPE_ANNOUNCEMENT ? 'Informasi' : null,
            ]),
            'label' => $this->label(),
            'routePrefix' => $this->routeName(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Post::query()->create($this->prepareData($request, null));

        return redirect()->route($this->routeName().'.index')->with('status', $this->label().' berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        abort_unless($post->type === $this->postType(), 404);

        Gate::authorize('update', $post);

        return view($this->viewPath().'.form', [
            'post' => $post,
            'label' => $this->label(),
            'routePrefix' => $this->routeName(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        abort_unless($post->type === $this->postType(), 404);

        $post->update($this->prepareData($request, $post));

        return redirect()->route($this->routeName().'.index')->with('status', $this->label().' berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_unless($post->type === $this->postType(), 404);

        Gate::authorize('delete', $post);

        $this->uploader->delete($post->image);
        $post->delete();

        return redirect()->route($this->routeName().'.index')->with('status', $this->label().' berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(PostRequest $request, ?Post $post): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        $data['type'] = $this->postType();
        $data['user_id'] = $request->user()->id;

        $slug = $data['slug'] ?? null;
        if ($slug === null || $slug === '') {
            $slug = $post?->slug ?: UniqueSlug::generate(Post::class, $data['title']);
        }
        $data['slug'] = $slug;

        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : ($post?->is_published ?? true);

        $data['published_at'] = ! empty($data['published_at'])
            ? $data['published_at']
            : ($post?->published_at ?? now());

        if ($this->postType() === Post::TYPE_NEWS) {
            $data['badge'] = null;
            $data['variant'] = null;
            $data['category'] = $data['category'] ?? null;
        } else {
            $data['category'] = null;
            $data['badge'] = filled($data['badge'] ?? null) ? $data['badge'] : 'Informasi';
            $data['variant'] = filled($data['variant'] ?? null) ? $data['variant'] : 'neutral';
            $data['author'] = filled($data['author'] ?? null)
                ? $data['author']
                : ($post?->author ?: ($request->user()->name ?? 'Biro Humas & Protokoler'));
        }

        if (blank($data['author'] ?? null)) {
            $data['author'] = $post?->author ?: ($request->user()->name ?? 'Admin Portal');
        }

        if (blank($data['excerpt'] ?? null) && filled($data['content'] ?? null)) {
            $data['excerpt'] = Str::limit(trim(strip_tags((string) $data['content'])), 160);
        }

        $data['image'] = $this->uploader->replace(
            $post?->image,
            $request->file('image'),
            $this->uploadFolder(),
            $request->boolean('remove_image')
        );

        return $data;
    }
}
