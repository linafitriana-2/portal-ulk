<?php

namespace Tests\Feature;

use App\Models\CampusEvent;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.campus-events.index'))->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Portal Administrasi')
            ->assertSee('Masuk ke Dashboard');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Portal');
    }

    public function test_login_email_is_case_insensitive(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
        ]);

        $this->post(route('login.store'), [
            'email' => 'Admin@Example.TEST',
            'password' => 'Rahasia123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'PasswordSalah!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'PasswordSalah!',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'Rahasia123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_editor_gets_forbidden_on_user_and_campus_event_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.campus-events.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_admin_can_access_user_and_campus_event_management(): void
    {
        $admin = User::factory()->admin()->create();
        $event = CampusEvent::factory()->create(['title' => 'Agenda Uji Akses Admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee($admin->email);

        $this->actingAs($admin)
            ->get(route('admin.campus-events.index'))
            ->assertOk()
            ->assertSee('Agenda Kegiatan Kampus')
            ->assertSee($event->title);
    }

    public function test_policies_enforce_admin_and_editor_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', CampusEvent::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Post::class));

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', CampusEvent::class));
        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
    }

    public function test_public_registration_routes_are_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pendaftar',
            'email' => 'pendaftar@example.test',
            'password' => 'Rahasia123!',
        ])->assertNotFound();
    }
}
