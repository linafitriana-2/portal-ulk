<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampusEventRequest;
use App\Models\CampusEvent;
use App\Support\ImageUploader;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CampusEventController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', CampusEvent::class);

        $search = trim((string) $request->query('q', ''));

        $events = CampusEvent::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('title', $term)
                        ->orWhereLike('slug', $term)
                        ->orWhereLike('location', $term)
                        ->orWhereLike('organizer', $term);
                });
            })
            ->orderedByStartDate()
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.campus-events.index', [
            'events' => $events,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', CampusEvent::class);

        return view('admin.campus-events.form', [
            'event' => new CampusEvent([
                'start_date' => now()->toDateString(),
                'is_active' => true,
            ]),
        ]);
    }

    public function store(CampusEventRequest $request): RedirectResponse
    {
        CampusEvent::query()->create($this->prepareData($request, null));

        return redirect()->route('admin.campus-events.index')->with('status', 'Agenda kegiatan kampus berhasil ditambahkan.');
    }

    public function edit(CampusEvent $event): View
    {
        Gate::authorize('update', $event);

        return view('admin.campus-events.form', [
            'event' => $event,
        ]);
    }

    public function update(CampusEventRequest $request, CampusEvent $event): RedirectResponse
    {
        $event->update($this->prepareData($request, $event));

        return redirect()->route('admin.campus-events.index')->with('status', 'Agenda kegiatan kampus berhasil diperbarui.');
    }

    public function destroy(CampusEvent $event): RedirectResponse
    {
        Gate::authorize('delete', $event);

        $this->uploader->delete($event->poster);
        $event->delete();

        return redirect()->route('admin.campus-events.index')->with('status', 'Agenda kegiatan kampus berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(CampusEventRequest $request, ?CampusEvent $event): array
    {
        $data = $request->validated();
        unset($data['poster'], $data['remove_poster']);

        $slug = $data['slug'] ?? null;
        if ($slug === null || $slug === '') {
            $slug = $event?->slug ?: UniqueSlug::generate(CampusEvent::class, $data['title']);
        }
        $data['slug'] = $slug;

        $data['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($event?->is_active ?? true);

        $data['poster'] = $this->uploader->replace(
            $event?->poster,
            $request->file('poster'),
            'agenda',
            $request->boolean('remove_poster')
        );

        return $data;
    }
}
