<?php

namespace Tests\Feature;

use App\Models\CampusEvent;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_news_and_public_page_reflects_changes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.news.store'), [
                'title' => 'Berita Uji Tahap Tiga',
                'slug' => '',
                'category' => 'Akademik',
                'author' => 'Tim Uji',
                'excerpt' => 'Ringkasan berita uji tahap tiga.',
                'content' => "Paragraf pertama berita uji.\n\nParagraf kedua berita uji.",
                'published_at' => '2026-12-17T10:00',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('status');

        $post = Post::query()->where('title', 'Berita Uji Tahap Tiga')->firstOrFail();

        $this->assertSame(Post::TYPE_NEWS, $post->type);
        $this->assertSame('berita-uji-tahap-tiga', $post->slug);
        $this->assertTrue($post->is_published);

        $this->get(route('public.news.show', $post->slug))
            ->assertOk()
            ->assertSee('Berita Uji Tahap Tiga')
            ->assertSee('Paragraf pertama berita uji.');

        $this->actingAs($admin)
            ->put(route('admin.news.update', $post), [
                'title' => 'Berita Uji Diperbarui',
                'slug' => $post->slug,
                'category' => 'Riset',
                'author' => 'Tim Uji',
                'excerpt' => 'Ringkasan berita yang diperbarui.',
                'content' => 'Isi berita yang diperbarui.',
                'published_at' => '2026-12-18T09:00',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.news.index'));

        $post->refresh();

        $this->assertSame('Berita Uji Diperbarui', $post->title);
        $this->assertSame('Riset', $post->category);

        $this->get(route('public.news.show', $post->slug))
            ->assertOk()
            ->assertSee('Berita Uji Diperbarui')
            ->assertSee('Isi berita yang diperbarui.');

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $post))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->get(route('public.news.show', $post->slug))->assertNotFound();
    }

    public function test_slug_is_generated_uniquely_and_duplicate_slug_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Berita Kembar',
            'slug' => '',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita kembar.',
            'content' => 'Isi berita kembar.',
            'published_at' => '2026-12-17T10:00',
            'is_published' => '1',
        ];

        $this->actingAs($admin)->post(route('admin.news.store'), $payload)->assertRedirect();
        $this->actingAs($admin)->post(route('admin.news.store'), $payload)->assertRedirect();

        $slugs = Post::query()->where('title', 'Berita Kembar')->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['berita-kembar', 'berita-kembar-2'], $slugs);

        $this->actingAs($admin)
            ->post(route('admin.news.store'), array_merge($payload, [
                'title' => 'Berita Slug Duplikat',
                'slug' => 'berita-kembar',
            ]))
            ->assertSessionHasErrors('slug');
    }

    public function test_editor_can_manage_news_and_announcements_but_cannot_open_admin_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Uji Editor',
                'slug' => '',
                'badge' => 'Penting',
                'variant' => 'gold',
                'excerpt' => 'Isi pengumuman uji editor.',
                'published_at' => '2026-12-17T08:00',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Pengumuman Uji Editor',
            'type' => Post::TYPE_ANNOUNCEMENT,
            'badge' => 'Penting',
        ]);

        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.announcements.index'))->assertOk();

        $adminOnlyRoutes = [
            route('admin.users.index'),
            route('admin.campus-events.index'),
            route('admin.hero-slides.index'),
            route('admin.pages.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.testimonials.index'),
            route('admin.site-links.index'),
        ];

        foreach ($adminOnlyRoutes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_upload_replace_and_delete_facility_image_on_configured_disk(): void
    {
        Storage::fake('portal-test');
        config()->set('portal.uploads.disk', 'portal-test');
        config()->set('portal.uploads.directory', 'uploads-test');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Unggah Uji',
                'slug' => '',
                'icon' => 'building',
                'summary' => 'Ringkasan fasilitas unggah uji.',
                'features' => "Poin pertama\nPoin kedua",
                'image' => UploadedFile::fake()->image('fasilitas.jpg', 640, 480),
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Fasilitas Unggah Uji')->firstOrFail();
        $firstImage = $facility->image;

        $this->assertStringStartsWith('uploads-test/fasilitas/', $firstImage);
        Storage::disk('portal-test')->assertExists($firstImage);
        $this->assertSame(['Poin pertama', 'Poin kedua'], $facility->features);

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Fasilitas Unggah Uji',
                'slug' => $facility->slug,
                'icon' => 'building',
                'summary' => 'Ringkasan fasilitas unggah uji.',
                'features' => "Poin pertama\nPoin kedua",
                'image' => UploadedFile::fake()->image('fasilitas-baru.jpg', 800, 600),
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $secondImage = $facility->image;

        $this->assertNotSame($firstImage, $secondImage);
        Storage::disk('portal-test')->assertMissing($firstImage);
        Storage::disk('portal-test')->assertExists($secondImage);

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('portal-test')->assertMissing($secondImage);
    }

    public function test_campus_event_active_state_and_unique_slug_control_public_visibility(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Agenda Uji Tahap Tiga',
            'slug' => '',
            'start_date' => '2027-02-01',
            'time' => '09.00 – 12.00 WIB',
            'location' => 'Aula Uji',
            'organizer' => 'Panitia Uji',
            'excerpt' => 'Ringkasan agenda uji.',
            'description' => "Paragraf agenda pertama.\n\nParagraf agenda kedua.",
            'is_active' => '1',
        ];

        $this->actingAs($admin)->post(route('admin.campus-events.store'), $payload)->assertRedirect();

        $event = CampusEvent::query()->where('title', 'Agenda Uji Tahap Tiga')->firstOrFail();

        $this->assertSame('agenda-uji-tahap-tiga', $event->slug);
        $this->assertTrue($event->is_active);

        $this->get(route('public.events.index'))->assertOk()->assertSee('Agenda Uji Tahap Tiga');
        $this->get(route('public.events.show', $event->slug))
            ->assertOk()
            ->assertSee('Agenda Uji Tahap Tiga')
            ->assertSee('Paragraf agenda pertama.');

        $this->actingAs($admin)
            ->put(route('admin.campus-events.update', $event), array_merge($payload, [
                'slug' => $event->slug,
                'is_active' => '0',
            ]))
            ->assertRedirect(route('admin.campus-events.index'));

        $event->refresh();

        $this->assertFalse($event->is_active);
        $this->get(route('public.events.index'))->assertOk()->assertDontSee('Agenda Uji Tahap Tiga');
        $this->get(route('public.events.show', $event->slug))->assertNotFound();

        $this->actingAs($admin)->post(route('admin.campus-events.store'), array_merge($payload, [
            'is_active' => '0',
        ]))->assertRedirect();

        $this->assertDatabaseHas('campus_events', [
            'title' => 'Agenda Uji Tahap Tiga',
            'slug' => 'agenda-uji-tahap-tiga-2',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_manage_pages_hero_programs_testimonials_links_and_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Hero Uji Admin',
                'badge' => 'Badge Uji',
                'description' => 'Deskripsi hero uji admin.',
                'primary_label' => 'Selengkapnya',
                'primary_url' => '/program-studi',
                'secondary_label' => 'Berita',
                'secondary_url' => '/berita',
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseHas('hero_slides', ['title' => 'Hero Uji Admin']);

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Halaman Uji Admin',
                'slug' => 'halaman-uji-admin',
                'subtitle' => 'Subjudul Uji',
                'meta_description' => 'Meta halaman uji.',
                'is_published' => '1',
                'paragraphs' => "Paragraf satu.\n\nParagraf dua.",
                'facts' => 'Fakta Uji | Nilai Uji',
                'stats' => 'Statistik Uji | 42',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::query()->where('slug', 'halaman-uji-admin')->firstOrFail();

        $this->assertSame(['Paragraf satu.', 'Paragraf dua.'], $page->content['paragraphs']);
        $this->assertSame([['label' => 'Fakta Uji', 'value' => 'Nilai Uji']], $page->content['facts']);
        $this->assertSame([['value' => '42', 'label' => 'Statistik Uji']], $page->content['stats']);

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'Halaman Uji Diperbarui',
                'slug' => 'halaman-uji-admin',
                'subtitle' => 'Subjudul Uji',
                'meta_description' => 'Meta halaman uji.',
                'is_published' => '1',
                'paragraphs' => 'Paragraf diperbarui.',
                'facts' => 'Fakta Uji | Nilai Baru',
                'stats' => 'Statistik Uji | 43',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page->refresh();

        $this->assertSame('Halaman Uji Diperbarui', $page->title);
        $this->assertSame(['Paragraf diperbarui.'], $page->content['paragraphs']);
        $this->assertSame('Nilai Baru', $page->content['facts'][0]['value']);

        $this->actingAs($admin)
            ->post(route('admin.study-programs.store'), [
                'name' => 'Program Studi Uji',
                'slug' => '',
                'faculty' => 'Fakultas Uji',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Deskripsi program studi uji.',
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', [
            'name' => 'Program Studi Uji',
            'slug' => 'program-studi-uji',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.testimonials.store'), [
                'quote' => 'Kutipan testimoni uji.',
                'name' => 'Nama Uji',
                'meta' => 'Alumni Uji',
                'initials' => '',
                'accent' => 'gold',
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Nama Uji',
            'initials' => 'NU',
            'accent' => 'gold',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'group_name' => 'sistem-informasi',
                'label' => 'Tautan Uji Admin',
                'url' => 'https://example.test/layanan',
                'is_external' => '1',
                'is_active' => '1',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseHas('site_links', ['label' => 'Tautan Uji Admin']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Uji',
                'email' => 'editor.uji@example.test',
                'role' => User::ROLE_EDITOR,
                'password' => 'Rahasia123!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor = User::query()->where('email', 'editor.uji@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_EDITOR, $editor->role);
        $this->assertTrue(Hash::check('Rahasia123!', $editor->password));
    }

    public function test_admin_user_email_is_stored_in_lowercase(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Kapital',
                'email' => '  Editor.Kapital@Example.TEST ',
                'role' => User::ROLE_EDITOR,
                'password' => 'Rahasia123!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Editor Kapital',
            'email' => 'editor.kapital@example.test',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', User::query()->where('email', 'editor.kapital@example.test')->firstOrFail()), [
                'name' => 'Editor Kapital Diperbarui',
                'email' => 'Editor.Kapital.Baru@Example.TEST',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Editor Kapital Diperbarui',
            'email' => 'editor.kapital.baru@example.test',
        ]);
    }

    public function test_public_pages_render_database_content_and_hide_inactive_records(): void
    {
        Page::factory()->create([
            'slug' => 'profil',
            'title' => 'Profil Uji Basis Data',
            'subtitle' => 'Identitas Uji',
            'meta_description' => 'Meta profil uji.',
            'content' => [
                'paragraphs' => ['Paragraf profil dari basis data.'],
                'facts' => [['label' => 'Fakta Uji', 'value' => 'Nilai Uji']],
                'stats' => [['value' => '123', 'label' => 'Statistik Uji']],
            ],
        ]);

        Page::factory()->create([
            'slug' => 'sambutan-pimpinan',
            'title' => 'Sambutan Uji Basis Data',
            'content' => [
                'greeting_title' => 'Sambutan Uji Basis Data',
                'name' => 'Rektor Uji',
                'role' => 'Rektor Universitas Uji',
                'quote' => 'Kutipan rektor dari basis data.',
            ],
        ]);

        Page::factory()->create([
            'slug' => 'visi-misi',
            'title' => 'Visi Misi Uji Basis Data',
            'content' => [
                'vision' => 'Visi dari basis data.',
                'missions' => ['Misi pertama dari basis data.', 'Misi kedua dari basis data.'],
            ],
        ]);

        HeroSlide::factory()->create([
            'title' => 'Hero Uji Basis Data',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Post::factory()->create([
            'title' => 'Berita Uji Basis Data',
            'slug' => 'berita-uji-basis-data',
            'category' => 'Akademik',
            'published_at' => now(),
            'is_published' => true,
        ]);

        Post::factory()->draft()->create([
            'title' => 'Berita Draf Tersembunyi',
            'slug' => 'berita-draf-tersembunyi',
        ]);

        Post::factory()->announcement()->create([
            'title' => 'Pengumuman Uji Basis Data',
            'slug' => 'pengumuman-uji-basis-data',
            'published_at' => now(),
            'is_published' => true,
        ]);

        CampusEvent::factory()->create([
            'title' => 'Agenda Uji Basis Data',
            'slug' => 'agenda-uji-basis-data',
            'start_date' => now()->addWeek()->toDateString(),
            'is_active' => true,
        ]);

        CampusEvent::factory()->inactive()->create([
            'title' => 'Agenda Nonaktif Tersembunyi',
            'slug' => 'agenda-nonaktif-tersembunyi',
        ]);

        StudyProgram::factory()->create([
            'name' => 'Program Studi Uji Basis Data',
            'slug' => 'program-studi-uji-basis-data',
            'faculty' => 'Fakultas Uji Basis Data',
            'description' => 'Deskripsi program studi dari basis data.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        StudyProgram::factory()->inactive()->create([
            'name' => 'Program Studi Nonaktif Tersembunyi',
            'slug' => 'program-studi-nonaktif-tersembunyi',
        ]);

        Facility::factory()->create([
            'name' => 'Fasilitas Uji Basis Data',
            'slug' => 'fasilitas-uji-basis-data',
            'summary' => 'Ringkasan fasilitas dari basis data.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Facility::factory()->inactive()->create([
            'name' => 'Fasilitas Nonaktif Tersembunyi',
            'slug' => 'fasilitas-nonaktif-tersembunyi',
        ]);

        Testimonial::factory()->create([
            'quote' => 'Kutipan testimoni dari basis data.',
            'name' => 'Nama Testimoni Uji',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Testimonial::factory()->inactive()->create([
            'quote' => 'Testimoni nonaktif tersembunyi.',
            'name' => 'Testimoni Nonaktif',
        ]);

        SiteLink::factory()->create([
            'group_name' => 'sistem-informasi',
            'label' => 'Tautan Aktif Uji',
            'url' => '/berita',
            'is_external' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        SiteLink::factory()->inactive()->create([
            'group_name' => 'sistem-informasi',
            'label' => 'Tautan Nonaktif Uji',
            'url' => '/berita',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Hero Uji Basis Data')
            ->assertSee('Kutipan rektor dari basis data.')
            ->assertSee('123')
            ->assertSee('Statistik Uji')
            ->assertSee('Berita Uji Basis Data')
            ->assertSee('Pengumuman Uji Basis Data')
            ->assertSee('Agenda Uji Basis Data')
            ->assertSee('Fakultas Uji Basis Data')
            ->assertSee('Fasilitas Uji Basis Data')
            ->assertSee('Kutipan testimoni dari basis data.')
            ->assertSee('Tautan Aktif Uji')
            ->assertDontSee('Berita Draf Tersembunyi')
            ->assertDontSee('Agenda Nonaktif Tersembunyi')
            ->assertDontSee('Program Studi Nonaktif Tersembunyi')
            ->assertDontSee('Fasilitas Nonaktif Tersembunyi')
            ->assertDontSee('Testimoni nonaktif tersembunyi.')
            ->assertDontSee('Tautan Nonaktif Uji');

        $this->get(route('public.profile'))
            ->assertOk()
            ->assertSee('Paragraf profil dari basis data.')
            ->assertSee('Fakta Uji')
            ->assertSee('Nilai Uji')
            ->assertSee('Visi dari basis data.')
            ->assertSee('Misi pertama dari basis data.');

        $this->get(route('public.study-programs'))
            ->assertOk()
            ->assertSee('Program Studi Uji Basis Data')
            ->assertSee('Deskripsi program studi dari basis data.')
            ->assertDontSee('Program Studi Nonaktif Tersembunyi');

        $this->get(route('public.facilities'))
            ->assertOk()
            ->assertSee('Fasilitas Uji Basis Data')
            ->assertSee('Ringkasan fasilitas dari basis data.')
            ->assertDontSee('Fasilitas Nonaktif Tersembunyi');

        $this->get(route('public.news.index'))
            ->assertOk()
            ->assertSee('Berita Uji Basis Data')
            ->assertDontSee('Berita Draf Tersembunyi');

        $this->get(route('public.events.index'))
            ->assertOk()
            ->assertSee('Agenda Uji Basis Data')
            ->assertDontSee('Agenda Nonaktif Tersembunyi');
    }

    public function test_admin_module_forms_render_without_blade_errors(): void
    {
        $admin = User::factory()->admin()->create();

        $createRoutes = [
            route('admin.news.create'),
            route('admin.announcements.create'),
            route('admin.campus-events.create'),
            route('admin.hero-slides.create'),
            route('admin.pages.create'),
            route('admin.study-programs.create'),
            route('admin.facilities.create'),
            route('admin.testimonials.create'),
            route('admin.site-links.create'),
            route('admin.users.create'),
        ];

        foreach ($createRoutes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $page = Page::factory()->create([
            'slug' => 'visi-misi',
            'title' => 'Visi Misi Uji Form',
            'content' => [
                'vision' => 'Visi uji form.',
                'missions' => ['Misi satu.', 'Misi dua.'],
            ],
        ]);

        $profile = Page::factory()->create([
            'slug' => 'profil',
            'title' => 'Profil Uji Form',
            'content' => [
                'paragraphs' => ['Paragraf satu.', 'Paragraf dua.'],
                'facts' => [['label' => 'Fakta', 'value' => 'Nilai']],
                'stats' => [['value' => '10', 'label' => 'Statistik']],
            ],
        ]);

        $facility = Facility::factory()->create();

        $editRoutes = [
            route('admin.news.edit', Post::factory()->create()),
            route('admin.announcements.edit', Post::factory()->announcement()->create()),
            route('admin.campus-events.edit', CampusEvent::factory()->create()),
            route('admin.hero-slides.edit', HeroSlide::factory()->create()),
            route('admin.pages.edit', $page),
            route('admin.pages.edit', $profile),
            route('admin.study-programs.edit', StudyProgram::factory()->create()),
            route('admin.facilities.edit', $facility),
            route('admin.testimonials.edit', Testimonial::factory()->create()),
            route('admin.site-links.edit', SiteLink::factory()->create()),
            route('admin.users.edit', User::factory()->editor()->create()),
        ];

        foreach ($editRoutes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
