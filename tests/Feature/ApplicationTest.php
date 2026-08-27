<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_and_guest_pages_are_protected(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/pengguna')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_manage_users(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'password' => 'password123']);
        $this->post('/login', ['username' => 'admin', 'password' => 'password123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->post('/pengguna', ['name' => 'Operator', 'username' => 'operator', 'password' => 'password123', 'password_confirmation' => 'password123'])->assertRedirect('/pengguna');
        $operator = User::where('username', 'operator')->firstOrFail();
        $this->put("/pengguna/{$operator->id}", ['name' => 'Operator Baru', 'username' => 'operator_baru', 'password' => '', 'password_confirmation' => ''])->assertRedirect('/pengguna');
        $this->delete("/pengguna/{$operator->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $operator->id]);
    }

    public function test_user_index_renders_create_and_edit_forms_in_modals(): void
    {
        $admin = User::factory()->create();
        $operator = User::factory()->create();

        $response = $this->actingAs($admin)->get('/pengguna');

        $response->assertSee('Tambah Pengguna')
            ->assertSee('data-bs-target=\'#create-user-modal\'', false)
            ->assertSee('id=\'create-user-modal\'', false)
            ->assertSee('data-bs-target=\'#edit-user-'.$operator->id.'-modal\'', false)
            ->assertSee('id=\'edit-user-'.$operator->id.'-modal\'', false);
    }
}
