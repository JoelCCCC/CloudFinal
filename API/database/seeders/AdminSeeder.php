<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => '$2y$12$eg3eoP1BtSfebRWiciRlp.xZP.EfojUmSOMyGhvt5F.QKpkgC6GBK', // password123
        ]);
    }
} 