<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Settings the app reads on every page, plus currencies.
 * Mail and SMS are seeded without any credentials; fill them in from Settings.
 */
class SettingsSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->seedJson('currencies');

        $now = now();
        $name = config('app.name') ?: 'Hospital Management System';

        // Images stay empty: app_setting() then shows the defaults in public/assets/images
        $this->firstRow('applications', [
            'id' => 1,
            'language_id' => 1,             // English (languages)
            'currency_id' => 1,             // BDT (currencies)
            'country_id' => 14,             // Bangladesh (countries)
            'title' => $name,
            'phone' => '',
            'email' => '',
            'website' => config('app.url') ?: '',
            'timezone' => 'Asia/Dhaka',
            'address' => '',
            'tax_no' => null,
            'prefix' => 'BT-',
            'rtl_ltr' => 1,
            'return_type' => 1,
            'floating_number' => 2,
            'negative_amount_symbol' => 2,
            'footer_text' => "© {$name}. All rights reserved.",
            'logo' => '',
            'sidebar_logo' => null,
            'sidebar_collapsed_logo' => null,
            'login_image' => null,
            'favicon' => null,
            'vat_setting' => 1,
            'vat_calculation' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->firstRow('password_settings', [
            'id' => 1,
            'uuid' => (string) Str::uuid(),
            'min_length' => 8,
            'max_lifetime' => 90,
            'password_complexcity' => '3',
            'password_history' => '4',
            'lock_out_duration' => '30',
            'session_idle_logout_time' => '50',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // No credentials in the repository: set the SMTP account in Settings > Mail Setup
        $this->firstRow('email_configs', [
            'id' => 1,
            'protocol' => 'smtp',
            'smtp_host' => '',
            'smtp_port' => '587',
            'smtp_user' => '',
            'smtp_pass' => '',
            'mailtype' => 'html',
            'isinvoice' => 0,
            'isservice' => 0,
            'isquotation' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Off until an API key is set in Settings > SMS Setup
        $this->firstRow('sms_configs', [
            'id' => 1,
            'api_key' => '',
            'sender_id' => null,
            'type' => 'text',
            'label' => 'transactional',
            'is_active' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /** Insert the single settings row only when the table is still empty. */
    private function firstRow(string $table, array $row): void
    {
        if (DB::table($table)->exists()) {
            $this->command?->line(sprintf('  %-22s already set, left unchanged', $table));

            return;
        }

        DB::table($table)->insert($row);
        $this->command?->line(sprintf('  %-22s added', $table));
    }
}
