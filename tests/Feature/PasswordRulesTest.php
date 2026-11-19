<?php

use App\Models\User;
use App\Support\Roles;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

test('passwords must contain upper case, lower case, numbers and special characters', function (string $password, bool $valid) {
    $validator = Validator::make(['password' => $password], ['password' => Password::default()]);

    expect($validator->passes())->toBe($valid);
})->with([
    'seed password' => ['Password1234+', true],
    'no upper case' => ['password1234+', false],
    'no lower case' => ['PASSWORD1234+', false],
    'no numbers' => ['Password+abc', false],
    'no symbols' => ['Password1234', false],
    'too short' => ['Pa1+', false],
]);

test('registration rejects weak passwords', function () {
    $this->post(route('register.store'), [
        'name' => 'Weak',
        'email' => 'weak@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('password');

    $this->assertGuest();
});

test('registered users become customers', function () {
    $this->post(route('register.store'), [
        'name' => 'New Customer',
        'email' => 'new@example.com',
        'password' => 'Password1234+',
        'password_confirmation' => 'Password1234+',
    ])->assertSessionHasNoErrors();

    expect(User::query()->where('email', 'new@example.com')->firstOrFail()->hasRole(Roles::CUSTOMER))->toBeTrue();
});
