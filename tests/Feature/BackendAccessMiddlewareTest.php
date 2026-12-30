<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackendAccessMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_frontend_pages(): void
    {
        $this->get('/')->assertOk();
        $this->get('/home')->assertOk();
        $this->get('/profile')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/berita')->assertOk();
    }

    public function test_guest_is_redirected_to_login_when_accessing_backend_routes(): void
    {
        $this->get(route('mahasiswa.index'))->assertRedirect(route('login'));
        $this->get(route('mahasiswa.tambahmahasiswa'))->assertRedirect(route('login'));
        $this->post(route('mahasiswa.insertmahasiswa'))->assertRedirect(route('login'));
        $this->get(route('mahasiswa.tampildata', 1))->assertRedirect(route('login'));
        $this->post(route('mahasiswa.editmahasiswa', 1))->assertRedirect(route('login'));
        $this->delete(route('mahasiswa.deletemahasiswa', 1))->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_guest_json_request_to_backend_returns_unauthorized(): void
    {
        $this->getJson(route('mahasiswa.index'))->assertUnauthorized();
    }

    public function test_guest_can_view_login_page(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Login Backend');
    }

    public function test_user_can_login_and_is_redirected_to_intended_backend_page(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $this->get(route('mahasiswa.tambahmahasiswa'))->assertRedirect(route('login'));

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('mahasiswa.tambahmahasiswa'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_access_backend_and_frontend_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('mahasiswa.index'))->assertOk();
        $this->actingAs($user)->get('/home')->assertOk();
        $this->actingAs($user)->get('/profile')->assertOk();
        $this->actingAs($user)->get('/contact')->assertOk();
        $this->actingAs($user)->get('/berita')->assertOk();
    }

    public function test_authenticated_user_cannot_access_guest_login_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect();
    }

    public function test_authenticated_user_can_logout_and_loses_backend_access(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('mahasiswa.index'))->assertRedirect(route('login'));
    }
}
