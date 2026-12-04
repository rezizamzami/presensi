<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Database dibuat ulang tiap tes agar hasil satu tes tidak memengaruhi tes lain.
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
