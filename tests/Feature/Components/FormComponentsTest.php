<?php

declare(strict_types=1);

// Memastikan x-form-field dan x-input menghasilkan HTML yang terhubung untuk pembaca layar (WCAG 1.3.1, 3.3.1).

it('links the input to its label, help, and error', function () {
    $html = $this->blade(
        '<x-form-field id="email" label="Email" help="Gunakan email dari admin." error="Email wajib diisi.">'
        .'<x-input name="email" type="email" />'
        .'</x-form-field>'
    );

    $html->assertSee('for="email"', false)
        ->assertSee('id="email"', false)
        ->assertSee('aria-describedby="email-help email-error"', false)
        ->assertSee('aria-invalid="true"', false)
        ->assertSee('id="email-help"', false)
        ->assertSee('id="email-error"', false);
});

it('omits aria-describedby and aria-invalid when there is no help or error', function () {
    $html = $this->blade(
        '<x-form-field id="nama" label="Nama">'
        .'<x-input name="nama" />'
        .'</x-form-field>'
    );

    $html->assertDontSee('aria-describedby', false)
        ->assertDontSee('aria-invalid', false);
});

// HTML awal harus tetap type="password" agar password tersembunyi walau JavaScript gagal dimuat.
it('adds an accessible show/hide toggle only to password inputs', function () {
    $password = $this->blade(
        '<x-form-field id="password" label="Password">'
        .'<x-input name="password" type="password" />'
        .'</x-form-field>'
    );

    $password->assertSee('type="password"', false)
        ->assertSee('type="button"', false)
        ->assertSee('aria-label="Tampilkan password"', false)
        ->assertSee('aria-controls="password"', false)
        ->assertSee('aria-pressed="false"', false);

    $text = $this->blade(
        '<x-form-field id="nama" label="Nama">'
        .'<x-input name="nama" />'
        .'</x-form-field>'
    );

    $text->assertDontSee('aria-pressed', false)
        ->assertDontSee('type="button"', false);
});
