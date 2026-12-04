<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class SocialMediaSeeder extends Seeder
{
    public function run(): void
    {
        
        $adminUser = User::where('email', 'superAdmin@one.com')->role('Super Admin')->first();

        if (!$adminUser) {
            $this->command->error('Admin user not found. Please run AdminSeeder first.');
            return;
        }
        Auth::setUser($adminUser);
         $socialMedias = [
            [
                'name' => 'Facebook',
                'slug' => 'facebook',
                'icon' => '<i class="ri-facebook-line"></i>',
                'created_by'=> $adminUser->id,
                'status' => SocialMedia::STATUS_ACTIVE,
            ],

            [
                'name' => 'Linkdin',
                'slug' => 'linkdin',
                'icon' => '<i class="ri-linkedin-line"></i>',
                'created_by'=> $adminUser->id,
                'status' => SocialMedia::STATUS_ACTIVE,
            ],

        ];

        foreach ($socialMedias as $socialMediaData) {
            SocialMedia::firstOrCreate(
                [
                    'slug' => $socialMediaData['slug'],
                ],
                $socialMediaData
            );
        }
        Auth::forgetUser();
        $this->command->info('Social media entries seeded successfully.');
    }
}
