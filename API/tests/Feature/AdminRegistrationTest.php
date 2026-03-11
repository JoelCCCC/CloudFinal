<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_register()
    {
        $response = $this->postJson('/api/admin/register', [
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'admin' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'token'
                ]);

        $this->assertDatabaseHas('admins', [
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
        ]);
    }

    public function test_admin_registration_requires_valid_data()
    {
        $response = $this->postJson('/api/admin/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_admin_registration_requires_unique_email()
    {
        Admin::create([
            'name' => 'Existing Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/admin/register', [
            'name' => 'New Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }
} 