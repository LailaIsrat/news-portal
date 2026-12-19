<?php

namespace Database\Seeders;

use App\Enum\CommonStatus;
use App\Models\RoleExtended;
use App\Models\SocialMedia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class SocialMediaSeeder extends Seeder
{
    public function run(): void
    {

        $adminUser = User::where('email', 'superAdmin@one.com')->role(RoleExtended::ROLE_SUPER_ADMIN)->first();

        if (!$adminUser) {
            $this->command->error('Admin user not found. Please run AdminSeeder first.');
            return;
        }
        $socialMedias = [
            [
                'name' => 'Facebook',
                'slug' => 'facebook',
                'icon_type' => SocialMedia::ICON_TYPE_FONT,
                'icon' => 'ri-facebook-line',
                'svg_icon' => null,
            ],
            [
                'name' => 'LinkedIn',
                'slug' => 'linkedin',
                'icon_type' => SocialMedia::ICON_TYPE_FONT,
                'icon' => 'ri-linkedin-line',
                'svg_icon' => null,
            ],
            [
                'name' => 'Instagram',
                'slug' => 'instagram',
                'icon_type' => SocialMedia::ICON_TYPE_SVG,
                'icon' => null,
                'svg_icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.5-3a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5Z"/></svg>',
            ],
            [
                'name' => 'YouTube',
                'slug' => 'youtube',
                'icon_type' => SocialMedia::ICON_TYPE_SVG,
                'icon' => null,
                'svg_icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg>',
            ],
        ];

        Auth::setUser($adminUser);

        try {
            foreach ($socialMedias as $socialMediaData) {
                SocialMedia::firstOrCreate(
                    ['slug' => $socialMediaData['slug']],
                    [
                    ...$socialMediaData,
                    'created_by' => $adminUser->id,
                    'status' => CommonStatus::ACTIVE->value,
                    ],
                );
            }
        } finally {
            Auth::forgetUser();
        }

        $this->command->info('Social media entries seeded successfully.');
    }
}
