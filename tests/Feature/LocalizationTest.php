<?php

declare(strict_types=1);

// Teks ini diubah manual dari bawaan laravel-lang; `php artisan lang:update` bisa menimpanya, tes ini menangkapnya.
it('keeps the customized Indonesian auth and validation wording', function (string $key, string $expected) {
    expect(__($key, [], 'id'))->toBe($expected);
})->with([
    ['auth.failed', 'Email atau password salah.'],
    ['auth.throttle', 'Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.'],
    ['validation.current_password', 'Password lama salah.'],
    ['validation.attributes.email', 'email'],
    ['validation.attributes.password', 'password'],
    ['validation.attributes.current_password', 'password lama'],
    ['validation.attributes.password_confirmation', 'konfirmasi password'],
]);
