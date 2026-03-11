<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_can_login_with_password123()
    {
        // Create admin with the specified password hash
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => '$2y$12$eg3eoP1BtSfebRWiciRlp.xZP.EfojUmSOMyGhvt5F.QKpkgC6GBK', // password123
        ]);

        $response = $this->postJson('/api/admin/admin_login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'admin' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'token'
                ]);
    }

    public function test_admin_login_fails_with_wrong_password()
    {
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => '$2y$12$eg3eoP1BtSfebRWiciRlp.xZP.EfojUmSOMyGhvt5F.QKpkgC6GBK', // password123
        ]);

        $response = $this->postJson('/api/admin/admin_login', [
            'email' => 'admin@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
                ->assertJson(['error' => 'Invalid credentials']);
    }
} 