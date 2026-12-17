<?php

namespace Tests\Feature;

use App\Models\CampusEvent;
use App\Models\Post;
use App\Models\User;
use App\Support\ImageUploader;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_url_uses_default_disk_for_uploaded_files(): void
    {
        Storage::fake('media-test', ['url' => 'https://cdn.example.test']);
        config()->set('filesystems.default', 'media-test');

        $this->assertSame('https://cdn.example.test/portal/berita/foto.jpg', Media::url('portal/berita/foto.jpg'));
        $this->assertSame('https://cdn.example.test/portal/berita/foto.jpg', Media::url('  portal/berita/foto.jpg  '));
    }

    public function test_media_url_keeps_bundled_assets_and_absolute_urls(): void
    {
        Storage::fake('media-test', ['url' => 'https://cdn.example.test']);
        config()->set('filesystems.default', 'media-test');

        $this->assertSame(asset('images/hero-campus-main.svg'), Media::url('images/hero-campus-main.svg'));
        $this->assertSame('https://example.test/gambar.jpg', Media::url('https://example.test/gambar.jpg'));
        $this->assertSame('/storage/lokal.jpg', Media::url('/storage/lokal.jpg'));
        $this->assertNull(Media::url(null));
        $this->assertNull(Media::url(''));
    }

    public function test_uploader_stores_and_deletes_on_default_disk(): void
    {
        Storage::fake('media-test');
        config()->set('filesystems.default', 'media-test');
        config()->set('portal.uploads.directory', 'portal-test');

        $uploader = app(ImageUploader::class);
        $path = $uploader->store(UploadedFile::fake()->image('foto.jpg'), 'berita');

        $this->assertStringStartsWith('portal-test/berita/', $path);
        Storage::disk('media-test')->assertExists($path);

        $uploader->delete($path);
        Storage::disk('media-test')->assertMissing($path);
    }

    public function test_uploader_stores_without_leading_slash_when_upload_directory_is_empty(): void
    {
        Storage::fake('s3');
        config()->set('filesystems.default', 's3');
        config()->set('portal.uploads.directory', '');

        $uploader = app(ImageUploader::class);
        $path = $uploader->store(UploadedFile::fake()->image('poster.jpg'), 'agenda');

        $this->assertStringStartsWith('agenda/', $path);
        $this->assertFalse(str_starts_with($path, '/'));
        Storage::disk('s3')->assertExists($path);
    }

    public function test_uploader_does_not_delete_bundled_sample_assets_or_external_urls(): void
    {
        Storage::fake('media-test');
        config()->set('filesystems.default', 'media-test');

        $uploader = app(ImageUploader::class);
        $uploader->delete('images/hero-campus-main.svg');
        $uploader->delete('https://example.test/gambar.jpg');
        $uploader->delete('/storage/lokal.jpg');

        Storage::disk('media-test')->assertMissing('images/hero-campus-main.svg');
    }

    public function test_admin_uploads_and_views_use_s3_disk_and_storage_url_when_default_disk_is_s3(): void
    {
        $publicBucketUrl = 'https://project-ref.supabase.co/storage/v1/object/public/portal';

        Storage::fake('public');
        Storage::fake('s3', ['url' => $publicBucketUrl]);
        config()->set('filesystems.default', 's3');
        config()->set('portal.uploads.directory', 'portal');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.news.store'), [
                'title' => 'Berita Uji Penyimpanan S3',
                'slug' => '',
                'category' => 'Akademik',
                'author' => 'Tim Uji S3',
                'excerpt' => 'Ringkasan berita uji S3.',
                'content' => 'Isi berita uji penyimpanan Supabase S3.',
                'published_at' => '2026-12-17T10:00',
                'is_published' => '1',
                'image' => UploadedFile::fake()->image('berita-s3.jpg', 640, 480),
            ])
            ->assertRedirect(route('admin.news.index'));

        $post = Post::query()->where('title', 'Berita Uji Penyimpanan S3')->firstOrFail();

        Storage::disk('s3')->assertExists($post->image);
        Storage::disk('public')->assertMissing($post->image);

        $expectedNewsUrl = $publicBucketUrl.'/'.$post->image;
        $this->assertSame($expectedNewsUrl, Storage::url($post->image));

        $this->get(route('public.news.show', $post->slug))
            ->assertOk()
            ->assertSee($expectedNewsUrl, false)
            ->assertDontSee('/storage/'.$post->image, false);

        $this->actingAs($admin)
            ->get(route('admin.news.edit', $post))
            ->assertOk()
            ->assertSee($expectedNewsUrl, false);

        $this->actingAs($admin)
            ->post(route('admin.campus-events.store'), [
                'title' => 'Agenda Uji Penyimpanan S3',
                'slug' => '',
                'start_date' => '2027-03-01',
                'time' => '09.00 – 12.00 WIB',
                'location' => 'Auditorium S3',
                'organizer' => 'Panitia S3',
                'excerpt' => 'Ringkasan agenda S3.',
                'description' => 'Deskripsi agenda uji S3.',
                'is_active' => '1',
                'poster' => UploadedFile::fake()->image('poster-s3.jpg', 640, 480),
            ])
            ->assertRedirect(route('admin.campus-events.index'));

        $event = CampusEvent::query()->where('title', 'Agenda Uji Penyimpanan S3')->firstOrFail();

        Storage::disk('s3')->assertExists($event->poster);
        Storage::disk('public')->assertMissing($event->poster);

        $expectedPosterUrl = $publicBucketUrl.'/'.$event->poster;
        $this->assertSame($expectedPosterUrl, Storage::url($event->poster));

        $this->get(route('public.events.show', $event->slug))
            ->assertOk()
            ->assertSee($expectedPosterUrl, false)
            ->assertDontSee('/storage/'.$event->poster, false);

        $this->actingAs($admin)
            ->get(route('admin.campus-events.edit', $event))
            ->assertOk()
            ->assertSee($expectedPosterUrl, false);

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $post))
            ->assertRedirect(route('admin.news.index'));

        Storage::disk('s3')->assertMissing($post->image);
    }
}
