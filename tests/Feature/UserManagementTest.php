<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertStatus(404);
    }

    public function test_guests_cannot_manage_users(): void
    {
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_default_locale_is_bengali_and_can_be_switched(): void
    {
        $this->get('/login')->assertSee('লগ ইন');

        $this->get('/locale/en')->assertRedirect();
        $this->get('/login')->assertSee('Log in');
    }

    public function test_authenticated_user_can_create_update_and_delete_users(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/users', [
            'name' => 'New Person',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/users');

        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->actingAs($admin)->put("/users/{$user->id}", [
            'name' => 'Renamed',
            'email' => 'new@example.com',
        ])->assertRedirect('/users');
        $this->assertSame('Renamed', $user->fresh()->name);

        $this->actingAs($admin)->delete("/users/{$user->id}")->assertRedirect('/users');
        $this->assertModelMissing($user);
    }

    public function test_user_cannot_delete_self(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->delete("/users/{$admin->id}")->assertSessionHasErrors('user');
        $this->assertModelExists($admin);
    }
}
