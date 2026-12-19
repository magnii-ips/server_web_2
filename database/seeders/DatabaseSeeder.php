<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $moderatorRole = Role::where('slug', 'moderator')->first();

        User::updateOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Модератор',
                'password' => 'password123',
                'role_id' => $moderatorRole?->id,
            ]
        );

        Article::factory()
            ->count(10)
            ->has(Comment::factory()->count(3))
            ->create();
    }
}