<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $tech = \App\Models\Category::create(['name' => 'Technology', 'slug' => 'technology']);
        $life = \App\Models\Category::create(['name' => 'Lifestyle', 'slug' => 'lifestyle']);

        \App\Models\Post::factory(10)->create([
            'user_id' => $user->id,
            'category_id' => $tech->id,
        ]);

        \App\Models\Page::factory(5)->create();
    }
}
