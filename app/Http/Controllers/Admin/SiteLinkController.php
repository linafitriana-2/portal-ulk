<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);

        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('label', $term)
                        ->orWhereLike('url', $term)
                        ->orWhereLike('group_name', $term);
                });
            })
            ->orderBy('group_name')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', SiteLink::class);

        return view('admin.site-links.form', [
            'link' => new SiteLink([
                'group_name' => 'sistem-informasi',
                'is_external' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        SiteLink::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan situs berhasil ditambahkan.');
    }

    public function edit(SiteLink $link): View
    {
        Gate::authorize('update', $link);

        return view('admin.site-links.form', [
            'link' => $link,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $link): RedirectResponse
    {
        $link->update($this->prepareData($request, $link));

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan situs berhasil diperbarui.');
    }

    public function destroy(SiteLink $link): RedirectResponse
    {
        Gate::authorize('delete', $link);

        $link->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan situs berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(SiteLinkRequest $request, ?SiteLink $link): array
    {
        $data = $request->validated();

        $data['is_external'] = $request->has('is_external')
            ? $request->boolean('is_external')
            : ($link?->is_external ?? true);
        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($link?->is_active ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $link?->sort_order ?? 0);

        return $data;
    }
}
