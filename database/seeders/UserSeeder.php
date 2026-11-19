<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Database\Seeder;

/**
 * One account per role, all with the password "Password1234+".
 */
class UserSeeder extends Seeder
{
    public const PASSWORD = 'Password1234+';

    /** @var array<string, array{name: string, email: string}> */
    public const USERS = [
        Roles::SUPER_ADMIN => ['name' => 'Super Admin', 'email' => 'superadmin@email.com'],
        Roles::ADMIN => ['name' => 'Admin', 'email' => 'admin@email.com'],
        Roles::USER => ['name' => 'User', 'email' => 'user@email.com'],
        Roles::CUSTOMER => ['name' => 'Customer', 'email' => 'customer@email.com'],
    ];

    public function run(): void
    {
        foreach (self::USERS as $role => $data) {
            $user = User::withTrashed()->updateOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => self::PASSWORD],
            );

            // The four role accounts must always exist: bring them back from the trash.
            if ($user->trashed()) {
                $user->restore();
            }

            $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();
            $user->syncRoles([$role]);
        }
    }
}
