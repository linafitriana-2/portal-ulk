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
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_and_model_relations_work(): void
    {
        $user = User::factory()->admin()->create();
        $post = Post::factory()->for($user)->create(['is_published' => true]);
        $draft = Post::factory()->for($user)->draft()->create();
        $announcement = Post::factory()->for($user)->announcement()->create();

        $this->assertTrue($user->isAdmin());
        $this->assertTrue($user->posts()->whereKey($post->id)->exists());
        $this->assertTrue($post->user->is($user));

        $this->assertTrue(Post::published()->whereKey($post->id)->exists());
        $this->assertFalse(Post::published()->whereKey($draft->id)->exists());
        $this->assertTrue(Post::news()->whereKey($post->id)->exists());
        $this->assertTrue(Post::announcements()->whereKey($announcement->id)->exists());

        $page = Page::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $slide = HeroSlide::factory()->create();
        $testimonial = Testimonial::factory()->create();
        $link = SiteLink::factory()->internal()->create();
        $event = CampusEvent::factory()->create();

        $this->assertIsArray($page->content);
        $this->assertIsArray($facility->features);
        $this->assertFalse($link->is_external);
        $this->assertTrue($program->exists);
        $this->assertTrue($slide->exists);
        $this->assertTrue($testimonial->exists);
        $this->assertTrue($event->exists);
    }

    public function test_campus_event_active_scope_excludes_inactive_events(): void
    {
        $active = CampusEvent::factory()->create();
        $inactive = CampusEvent::factory()->inactive()->create();

        $activeIds = CampusEvent::active()->pluck('id');

        $this->assertTrue($activeIds->contains($active->id));
        $this->assertFalse($activeIds->contains($inactive->id));
    }

    public function test_database_seeder_creates_admin_from_config_and_all_content(): void
    {
        config()->set('portal.admin.email', 'admin@example.test');
        config()->set('portal.admin.password', 'Rahasia123!');

        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('Rahasia123!', $admin->password));

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('pages', 3);
        $this->assertDatabaseCount('hero_slides', 3);
        $this->assertDatabaseCount('posts', 12);
        $this->assertSame(9, Post::news()->count());
        $this->assertSame(3, Post::announcements()->count());
        $this->assertDatabaseCount('study_programs', 17);
        $this->assertDatabaseCount('facilities', 5);
        $this->assertDatabaseCount('testimonials', 2);
        $this->assertDatabaseCount('site_links', 10);
        $this->assertDatabaseCount('campus_events', 5);
        $this->assertSame(4, CampusEvent::active()->count());

        $this->assertDatabaseHas('campus_events', [
            'slug' => 'rapat-koordinasi-pengelolaan-beasiswa-internal',
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('campus_events', [
            'slug' => 'simposium-nasional-transformasi-digital-pendidikan-tinggi',
            'is_active' => true,
        ]);
    }

    public function test_seeder_skips_admin_creation_when_credentials_are_not_configured(): void
    {
        config()->set('portal.admin.email', null);
        config()->set('portal.admin.password', null);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('campus_events', 5);
    }
}
