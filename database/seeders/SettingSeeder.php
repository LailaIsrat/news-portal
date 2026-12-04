<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class SettingSeeder extends Seeder
{
    public function run(): void
    {

        // Create default setting if not exists
        $setting = Setting::firstOrCreate(
            ['id' => 1],
            [
                'website_name' => 'Hosting v1.0',
                'website_slug' => 'hosting-v1',
                'website_phone' => '01789985668',
                'website_email' => 'support@hostingv1.com',
                'website_short_description' => 'Professional web hosting services with 99.99% uptime. KVM/NAT VPS, dedicated servers, domain registration, and SSL certificates.',
                'website_address' => '123 Tech Street, Silicon Valley, CA 94000',
            ]
        );

        // Create default SEO for the setting
        if ($setting && !$setting->seo) {
            Seo::create([
                'seoable_id' => $setting->id,
                'seoable_type' => Setting::class,
                'seo_title'        => 'Hosting v1.0 — Premium Web Hosting, VPS & Dedicated Servers',
                'seo_description'  => 'Professional web hosting services with 99.99% uptime. KVM/NAT VPS, dedicated servers, domain registration, and SSL certificates. Trusted by 50,000+ customers worldwide.',
                'seo_keywords'     => 'web hosting, VPS hosting, dedicated servers, domain registration, SSL certificates, cloud hosting, KVM VPS',
                'meta_title' => 'Hosting v1.0 — Premium Web Hosting, VPS & Dedicated Servers',
                'meta_description' => 'Professional web hosting services with 99.99% uptime. KVM/NAT VPS, dedicated servers, domain registration, and SSL certificates. Trusted by 50,000+ customers worldwide.',
                'meta_keywords' => 'web hosting, VPS hosting, dedicated servers, domain registration, SSL certificates, cloud hosting, KVM VPS',
            ]);
        }

        $this->command->info('Default setting created successfully.');
    }
}