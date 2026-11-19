<?php

use App\Support\Roles;

test('there is a single login page and the panel exposes none', function () {
    $this->get('/login')->assertOk();
    $this->get('/admin/login')->assertNotFound();
});

test('guests trying to open the panel are sent to the unified login', function () {
    $this->get('/admin')->assertRedirect(route('login'));
});

test('customers sign in at /login and land in the customer area', function () {
    $customer = userWithRole(Roles::CUSTOMER);

    $this->post(route('login.store'), [
        'email' => $customer->email,
        'password' => 'password',
    ])->assertSessionHasNoErrors()->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($customer);
});

test('panel roles sign in at /login and land in filament', function (string $role) {
    $user = userWithRole($role);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSessionHasNoErrors()->assertRedirect(route('filament.admin.pages.dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->get('/admin')->assertOk();
})->with([Roles::SUPER_ADMIN, Roles::ADMIN, Roles::USER]);

test('panel users return to the panel page they originally requested', function () {
    $admin = userWithRole(Roles::ADMIN);

    $this->get('/admin/stages')->assertRedirect(route('login'));

    $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(url('/admin/stages'));
});

test('customers are never redirected into the panel after login', function () {
    $customer = userWithRole(Roles::CUSTOMER);

    $this->get('/admin/stages');

    $this->post(route('login.store'), ['email' => $customer->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));
});

test('customers are forbidden from the admin panel', function () {
    $this->actingAs(userWithRole(Roles::CUSTOMER))
        ->get('/admin')
        ->assertForbidden();
});

test('panel users are redirected from the customer area to filament', function () {
    $this->actingAs(userWithRole(Roles::ADMIN))
        ->get(route('dashboard'))
        ->assertRedirect(route('filament.admin.pages.dashboard'));
});

test('signing out of the panel returns to the unified login', function () {
    $this->actingAs(userWithRole(Roles::ADMIN))
        ->post(route('filament.admin.auth.logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
