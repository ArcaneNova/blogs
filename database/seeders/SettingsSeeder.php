<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_title',
                'value' => 'My Blog',
                'type' => 'string',
                'description' => 'Site title displayed in header',
            ],
            [
                'key' => 'site_description',
                'value' => 'A wonderful blog about technology and life',
                'type' => 'text',
                'description' => 'Site description for meta tags',
            ],
            [
                'key' => 'mail_driver',
                'value' => 'smtp',
                'type' => 'string',
                'description' => 'Email driver configuration',
            ],
            [
                'key' => 'mail_host',
                'value' => 'smtp.gmail.com',
                'type' => 'string',
                'description' => 'SMTP host for email',
            ],
            [
                'key' => 'mail_port',
                'value' => '587',
                'type' => 'string',
                'description' => 'SMTP port for email',
            ],
            [
                'key' => 'mail_username',
                'value' => '',
                'type' => 'string',
                'description' => 'SMTP username',
            ],
            [
                'key' => 'mail_password',
                'value' => '',
                'type' => 'string',
                'description' => 'SMTP password',
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'type' => 'string',
                'description' => 'Email encryption method',
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'noreply@example.com',
                'type' => 'string',
                'description' => 'From email address',
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'My Blog',
                'type' => 'string',
                'description' => 'From name for emails',
            ],
            [
                'key' => 'contact_email',
                'value' => 'contact@example.com',
                'type' => 'string',
                'description' => 'Contact email address',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}