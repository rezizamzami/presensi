<?php

declare(strict_types=1);

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Alur akun baru atau hasil reset: wajib ganti password sebelum memakai sistem (PRD 3.2).

function employeeUser(bool $forced): User
{
    $user = User::factory();
    $employee = Employee::factory()->create([
        'user_id' => $forced ? $user->mustChangePassword() : $user,
    ]);

    return $employee->user;
}

beforeEach(fn () => $this->withoutVite());

it('redirects a user who must change password away from other pages', function () {
    $this->actingAs(employeeUser(true))
        ->get('/')
        ->assertRedirect(route('password.change'));
});

it('lets a forced user open the change page and log out', function () {
    $user = employeeUser(true);

    $this->actingAs($user)->get(route('password.change'))
        ->assertOk()
        ->assertSee('Buat password baru');

    $this->actingAs($user)->post(route('logout'))->assertRedirect('/');
    $this->assertGuest();
});

it('does not block a user who has already changed password', function () {
    $this->actingAs(employeeUser(false))->get('/')->assertOk();
});

it('sends a guest to login', function () {
    $this->get(route('password.change'))->assertRedirect(route('login'));
});

it('changes the password, clears the flag, and unblocks the user', function () {
    $user = employeeUser(true);

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'Pegawai#2026',
            'password' => 'PasswordBaru#1',
            'password_confirmation' => 'PasswordBaru#1',
        ])
        ->assertRedirect('/');

    $user->refresh();
    expect(Hash::check('PasswordBaru#1', $user->password))->toBeTrue()
        ->and($user->must_change_password)->toBeFalse();

    $this->actingAs($user)->get('/')->assertOk();
});

it('rejects invalid input and keeps the flag', function (array $input, string $field) {
    $user = employeeUser(true);

    $this->actingAs($user)
        ->from(route('password.change'))
        ->put(route('password.update'), $input)
        ->assertRedirect(route('password.change'))
        ->assertSessionHasErrors($field);

    expect($user->refresh()->must_change_password)->toBeTrue();
})->with([
    'wrong current password' => [['current_password' => 'salah', 'password' => 'PasswordBaru#1', 'password_confirmation' => 'PasswordBaru#1'], 'current_password'],
    'too short' => [['current_password' => 'Pegawai#2026', 'password' => 'Pendek1', 'password_confirmation' => 'Pendek1'], 'password'],
    'confirmation differs' => [['current_password' => 'Pegawai#2026', 'password' => 'PasswordBaru#1', 'password_confirmation' => 'Lain#12345'], 'password'],
    'same as current' => [['current_password' => 'Pegawai#2026', 'password' => 'Pegawai#2026', 'password_confirmation' => 'Pegawai#2026'], 'password'],
]);

it('sends a forced user to the change page right after login', function () {
    $user = employeeUser(true);

    $this->post(route('login'), ['email' => $user->email, 'password' => 'Pegawai#2026'])
        ->assertRedirect(route('password.change'));
});
