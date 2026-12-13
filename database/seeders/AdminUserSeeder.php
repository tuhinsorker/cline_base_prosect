<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

/**
 * The first Super Admin account.
 *
 * Passwords never live in the code. Set them in .env before seeding:
 *   SEED_ADMIN_EMAIL=admin@example.com
 *   SEED_ADMIN_PASSWORD=...
 * Without a password a random one is made and printed once.
 * If the email already exists, nothing is changed.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $email = env('SEED_ADMIN_EMAIL') ?: 'admin@example.com';

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->command?->line(sprintf('  %-28s already exists, skipped', $email));

            return;
        }

        $password = env('SEED_ADMIN_PASSWORD');
        $plain = $password ?: Str::password(14, symbols: false);

        $id = DB::table('users')->insertGetId([
            'uuid' => (string) Str::uuid(),
            'user_type_id' => 1,
            'full_name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($plain),
            'is_verified' => 1,
            'email_verified_at' => now(),
            'is_active' => 1,
            'self' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::find($id)->assignRole('Super Admin');

        if ($this->command) {
            $this->command->newLine();
            $this->command->warn('Super Admin created. Note the password now; it is not shown again:');
            $this->command->table(['Email', 'Password'], [[$email, $password ? '(from .env)' : $plain]]);
        }
    }
}
