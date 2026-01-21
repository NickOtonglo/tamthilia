<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/sign-up', [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'username' => 'testuser',
            'password' => 'password',
            'password_confirmation' => 'password',
            'locale' => 'en',
            'timezone' => 'UTC',
        ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'message' => 'User testuser registered successfully.',
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => 'testuser@example.com',
            'username' => 'testuser',
        ]);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'role' => 'user',
            'locale' => 'en',
            'timezone' => 'UTC',
            'is_active' => true,
        ]);

        $response = $this->postJson('/sign-in', [
            'email' => 'testuser@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                    ->assertJson([
                        'message' => 'Login successful.',
                    ]);
        
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'role' => 'user',
            'locale' => 'en',
            'timezone' => 'UTC',
            'is_active' => true,
        ]);

        // $response = $this->postJson('/sign-in', [
        //     'email' => 'testuser@example.com',
        //     'password' => 'password',
        // ]);

        $this->actingAs($user, 'web');

        $response = $this->postJson('/sign-out');

        $response->assertStatus(200)
                    ->assertJson([
                        'message' => 'Logout successful.',
                    ]);

        $this->assertGuest('web');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
        ]);
    }
}
