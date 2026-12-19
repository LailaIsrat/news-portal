<?php

namespace Database\Seeders;

use App\Enum\CommonStatus;
use App\Models\Reaction;
use App\Models\RoleExtended;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class ReactionSeeder extends Seeder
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

        $reactions = [
            ['name' => 'Like', 'slug' => 'like', 'icon' => 'ri-thumb-up-line'],
            ['name' => 'Love', 'slug' => 'love', 'icon' => 'ri-heart-line'],
            ['name' => 'Angry', 'slug' => 'angry', 'icon' => 'ri-emotion-angry-line'],
            ['name' => 'Sad', 'slug' => 'sad', 'icon' => 'ri-emotion-sad-line'],
            ['name' => 'Wow', 'slug' => 'wow', 'icon' => 'ri-emotion-line'],
        ];

        Auth::setUser($adminUser);

        try {
            foreach ($reactions as $reaction) {
                Reaction::firstOrCreate(
                    ['slug' => $reaction['slug']],
                    [
                        ...$reaction,
                        'icon_type' => Reaction::ICON_TYPE_FONT,
                        'svg_icon' => null,
                        'created_by' => $adminUser->id,
                        'status' => CommonStatus::ACTIVE->value,
                    ],
                );
            }
        } finally {
            Auth::forgetUser();
        }

        $this->command->info('Reaction entries seeded successfully.');
    }
}
