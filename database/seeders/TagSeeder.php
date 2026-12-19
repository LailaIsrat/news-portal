<?php

namespace Database\Seeders;

use App\Enum\CommonStatus;
use App\Models\RoleExtended;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('email', 'superAdmin@one.com')
            ->role(RoleExtended::ROLE_SUPER_ADMIN)
            ->first();

        if (!$adminUser) {
            $this->command->error('Admin user not found. Please run UserSeeder first.');

            return;
        }

        $tags = [
            ['name' => 'Politics', 'slug' => 'politics', 'icon' => 'ri-government-line'],
            ['name' => 'World', 'slug' => 'world', 'icon' => 'ri-earth-line'],
            ['name' => 'Business', 'slug' => 'business', 'icon' => 'ri-briefcase-4-line'],
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => 'ri-cpu-line'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'ri-football-line'],
        ];

        Auth::setUser($adminUser);

        try {
            foreach ($tags as $tag) {
                Tag::firstOrCreate(
                    ['slug' => $tag['slug']],
                    [
                        ...$tag,
                        'created_by' => $adminUser->id,
                        'status' => CommonStatus::ACTIVE->value,
                    ],
                );
            }
        } finally {
            Auth::forgetUser();
        }

        $this->command->info('Tag entries seeded successfully.');
    }
}
