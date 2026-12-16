<?php

namespace App\Http\Controllers;

use App\Models\CampusEvent;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\Media;
use App\Support\Text;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $profilePage = $this->page('profil');
        $profileContent = $this->pageContent($profilePage);

        $stats = is_array($profileContent['stats'] ?? null) ? $profileContent['stats'] : [];
        $facilities = $this->facilityItems();

        return $this->render('public.home', [
            'heroSlides' => $this->heroSlides(),
            'rector' => $this->rector(),
            'stats' => $stats,
            'latestNews' => $this->newsItems(
                Post::query()->news()->published()->orderByDesc('published_at')->orderByDesc('id')->take(2)->get()
            ),
            'announcements' => $this->announcementItems(
                Post::query()->announcements()->published()->orderByDesc('published_at')->orderByDesc('id')->take(3)->get()
            ),
            'events' => $this->eventItems(
                CampusEvent::query()->active()->orderedByStartDate()->orderBy('id')->take(3)->get()
            ),
            'studyPrograms' => $this->studyProgramClusters(),
            'facilities' => array_slice($facilities, 0, 3),
            'facilityImage' => $facilities[0]['image'] ?? Media::url('images/facility-library.svg'),
            'testimonials' => $this->testimonialItems(
                Testimonial::query()->active()->orderBy('sort_order')->orderBy('id')->get()
            ),
        ]);
    }

    public function profile(): View
    {
        $profilePage = $this->page('profil');
        $profileContent = $this->pageContent($profilePage);
        $visionPage = $this->page('visi-misi');
        $visionContent = $this->pageContent($visionPage);

        return $this->render('public.profile', [
            'profilePage' => $profilePage,
            'paragraphs' => is_array($profileContent['paragraphs'] ?? null) ? $profileContent['paragraphs'] : [],
            'facts' => is_array($profileContent['facts'] ?? null) ? $profileContent['facts'] : [],
            'stats' => is_array($profileContent['stats'] ?? null) ? $profileContent['stats'] : [],
            'rector' => $this->rector(),
            'visionTitle' => $visionPage?->title ?: 'Visi & Misi',
            'vision' => (string) ($visionContent['vision'] ?? ''),
            'missions' => is_array($visionContent['missions'] ?? null) ? $visionContent['missions'] : [],
        ]);
    }

    public function studyPrograms(): View
    {
        $studyPrograms = $this->studyProgramClusters();

        return $this->render('public.study-programs', [
            'studyPrograms' => $studyPrograms,
            'totalPrograms' => array_sum(array_map(
                fn (array $cluster): int => count($cluster['programs']),
                $studyPrograms
            )),
        ]);
    }

    public function facilities(): View
    {
        return $this->render('public.facilities', [
            'facilities' => $this->facilityItems(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $categories = array_merge(['Semua'], Post::CATEGORIES);
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');

        if (! in_array($category, $categories, true)) {
            $category = 'Semua';
        }

        $news = Post::query()
            ->news()
            ->published()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereLike('title', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('category', $term);
                });
            })
            ->when($category !== 'Semua', fn ($query) => $query->where('category', $category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return $this->render('public.news.index', [
            'news' => $news->through(fn (Post $post): array => $this->newsData($post)),
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'totalNews' => $news->total(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::query()->news()->published()->where('slug', $slug)->first();

        abort_if($post === null, 404);

        $related = Post::query()
            ->news()
            ->published()
            ->where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return $this->render('public.news.show', [
            'article' => $this->newsData($post, true),
            'relatedNews' => $this->newsItems($related),
        ]);
    }

    public function eventsIndex(): View
    {
        $events = CampusEvent::query()->active()->orderedByStartDate()->orderBy('id')->get();

        return $this->render('public.events.index', [
            'events' => $this->eventItems($events),
        ]);
    }

    public function eventsShow(string $slug): View
    {
        $event = CampusEvent::query()->active()->where('slug', $slug)->first();

        abort_if($event === null, 404);

        $otherEvents = CampusEvent::query()
            ->active()
            ->where('slug', '!=', $slug)
            ->orderedByStartDate()
            ->orderBy('id')
            ->take(3)
            ->get();

        return $this->render('public.events.show', [
            'event' => $this->eventData($event),
            'otherEvents' => $this->eventItems($otherEvents),
        ]);
    }

    private function render(string $view, array $data = []): View
    {
        return view($view, array_merge([
            'institution' => $this->institution(),
            'linkGroups' => $this->footerLinkGroups(),
        ], $data));
    }

    private function institution(): array
    {
        return [
            'name' => 'Universitas Lentera Khatulistiwa',
            'short_name' => 'ULK',
            'tagline' => 'Unggul · Berkarakter · Mendunia',
            'address' => 'Jl. Khatulistiwa Raya No. 1, Pontianak 78124, Kalimantan Barat',
            'phone' => '(0561) 740-2100',
            'email' => 'humas@lenterakhatulistiwa.ac.id',
            'accreditation' => 'Terakreditasi Unggul BAN-PT',
        ];
    }

    private function page(string $slug): ?Page
    {
        return Page::query()->published()->where('slug', $slug)->first();
    }

    /**
     * @return array<string, mixed>
     */
    private function pageContent(?Page $page): array
    {
        return is_array($page?->content) ? $page->content : [];
    }

    /**
     * @return array<string, mixed>
     */
    private function rector(): array
    {
        $page = $this->page('sambutan-pimpinan');
        $content = $this->pageContent($page);

        return [
            'name' => (string) ($content['name'] ?? 'Rektor Universitas Lentera Khatulistiwa'),
            'role' => (string) ($content['role'] ?? 'Rektor Universitas Lentera Khatulistiwa'),
            'image' => Media::url($page?->image ?: 'images/rector-portrait.svg'),
            'greeting_title' => (string) ($content['greeting_title'] ?? $page?->title ?? 'Sambutan Pimpinan'),
            'quote' => (string) ($content['quote'] ?? ''),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        return HeroSlide::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide): array => [
                'badge' => $slide->badge,
                'title' => $slide->title,
                'description' => $slide->description,
                'image' => Media::url($slide->image ?: 'images/hero-campus-main.svg'),
                'primary_label' => $slide->primary_label,
                'primary_url' => $slide->primary_url,
                'secondary_label' => $slide->secondary_label,
                'secondary_url' => $slide->secondary_url,
            ])
            ->all();
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return array<int, array<string, mixed>>
     */
    private function newsItems(Collection $posts): array
    {
        return $posts->map(fn (Post $post): array => $this->newsData($post))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function newsData(Post $post, bool $withContent = false): array
    {
        $publishedAt = $post->published_at;

        $data = [
            'slug' => $post->slug,
            'title' => $post->title,
            'category' => $post->category,
            'published_at' => $publishedAt?->toDateString() ?? '',
            'date_label' => $publishedAt ? $this->formatDate($publishedAt) : '',
            'date_short' => $publishedAt ? $this->formatDate($publishedAt, true) : '',
            'author' => $post->author,
            'image' => Media::url($post->image ?: 'images/news-graduation.svg'),
            'excerpt' => $post->excerpt,
        ];

        if ($withContent) {
            $data['content'] = Text::lines($post->content);
        }

        return $data;
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return array<int, array<string, mixed>>
     */
    private function announcementItems(Collection $posts): array
    {
        return $posts->map(fn (Post $post): array => [
            'badge' => $post->badge ?: 'Informasi',
            'variant' => $post->variant ?: 'neutral',
            'date' => $post->published_at ? $this->formatDate($post->published_at, true) : '',
            'title' => $post->title,
            'excerpt' => $post->excerpt,
        ])->values()->all();
    }

    /**
     * @param  Collection<int, CampusEvent>  $events
     * @return array<int, array<string, mixed>>
     */
    private function eventItems(Collection $events): array
    {
        return $events->map(fn (CampusEvent $event): array => $this->eventData($event))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function eventData(CampusEvent $event): array
    {
        $startDate = $event->start_date;

        return [
            'slug' => $event->slug,
            'title' => $event->title,
            'start_date' => $startDate?->toDateString() ?? '',
            'date_label' => $startDate ? $this->formatDate($startDate) : '',
            'date_short' => $startDate ? $this->formatDate($startDate, true) : '',
            'day' => $startDate?->day ?? '',
            'month_short' => $startDate ? $this->monthName($startDate->month, true) : '',
            'time' => $event->time ?: '—',
            'location' => $event->location,
            'organizer' => $event->organizer,
            'poster' => Media::url($event->poster ?: 'images/event-symposium.svg'),
            'excerpt' => $event->excerpt,
            'description' => Text::lines($event->description),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyProgramClusters(): array
    {
        $icons = [
            'Teknik & Sains' => 'cpu',
            'Ekonomi & Bisnis' => 'trending-up',
            'Hukum & Sosial' => 'scale',
            'Ilmu Kesehatan' => 'heart-pulse',
        ];

        return StudyProgram::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('faculty')
            ->map(function (Collection $group, string $faculty) use ($icons): array {
                $first = $group->first();

                return [
                    'name' => $faculty,
                    'icon' => $icons[$faculty] ?? 'graduation-cap',
                    'summary' => $first?->description ?? '',
                    'programs' => $group->map(fn (StudyProgram $program): array => [
                        'name' => $program->name,
                        'degree' => $program->degree,
                        'accreditation' => $program->accreditation,
                    ])->values()->all(),
                    'program_count' => $group->count(),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilityItems(): array
    {
        return Facility::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Facility $facility): array => [
                'name' => $facility->name,
                'icon' => $facility->icon ?: 'building',
                'image' => Media::url($facility->image ?: 'images/facility-library.svg'),
                'summary' => $facility->summary,
                'features' => is_array($facility->features) ? $facility->features : [],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Testimonial>  $testimonials
     * @return array<int, array<string, mixed>>
     */
    private function testimonialItems(Collection $testimonials): array
    {
        return $testimonials->map(fn (Testimonial $testimonial): array => [
            'quote' => $testimonial->quote,
            'name' => $testimonial->name,
            'meta' => $testimonial->meta,
            'initials' => $testimonial->initials,
            'photo' => Media::url($testimonial->photo),
            'accent' => $testimonial->accent ?: 'primary',
        ])->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function footerLinkGroups(): array
    {
        $titles = [
            'sistem-informasi' => 'Sistem Informasi Kampus',
            'layanan-administrasi' => 'Layanan & Administrasi',
        ];

        return SiteLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('group_name')
            ->map(fn (Collection $group, string $groupName): array => [
                'name' => $groupName,
                'title' => $titles[$groupName] ?? Str::headline($groupName),
                'links' => $group->map(fn (SiteLink $link): array => [
                    'label' => $link->label,
                    'url' => $link->url,
                    'is_external' => $link->is_external && $link->url !== '#' && ! Str::startsWith($link->url, '/'),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    private function formatDate(Carbon $date, bool $short = false): string
    {
        return $date->day.' '.$this->monthName($date->month, $short).' '.$date->year;
    }

    private function monthName(int $month, bool $short = false): string
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $shortMonths = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        return $short ? $shortMonths[$month] : $months[$month];
    }
}
