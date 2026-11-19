<?php

use App\Models\User;
use App\Support\Roles;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('the seeder creates the four roles', function () {
    seedRoles();

    expect(Role::query()->pluck('name')->sort()->values()->all())
        ->toBe(['admin', 'customer', 'super-admin', 'user']);
});

test('the seeder creates one @email.com account per role with the shared password', function () {
    $this->seed(DatabaseSeeder::class);

    foreach (UserSeeder::USERS as $role => $data) {
        $user = User::query()->where('email', $data['email'])->firstOrFail();

        expect($user->email)->toEndWith('@email.com')
            ->and($user->hasRole($role))->toBeTrue()
            ->and(Hash::check('Password1234+', $user->password))->toBeTrue()
            ->and($user->hasVerifiedEmail())->toBeTrue();
    }
});

test('the seeders are idempotent', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(4)
        ->and(Role::query()->count())->toBe(4);
});

test('only panel roles can access the filament panel', function (string $role, bool $expected) {
    $user = userWithRole($role);

    expect($user->isPanelUser())->toBe($expected);
})->with([
    [Roles::SUPER_ADMIN, true],
    [Roles::ADMIN, true],
    [Roles::USER, true],
    [Roles::CUSTOMER, false],
]);

test('admin can manage everything except roles', function () {
    $admin = userWithRole(Roles::ADMIN);

    expect($admin->can('Delete:Stage'))->toBeTrue()
        ->and($admin->can('ViewAny:User'))->toBeTrue()
        ->and($admin->can('ViewAny:Role'))->toBeFalse();
});

test('user role edits content but cannot delete it nor manage users', function () {
    $user = userWithRole(Roles::USER);

    expect($user->can('Update:Topic'))->toBeTrue()
        ->and($user->can('Delete:Topic'))->toBeFalse()
        ->and($user->can('ViewAny:User'))->toBeFalse();
});
