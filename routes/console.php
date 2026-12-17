<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('tur:admin {email?} {--nama=}', function (?string $email = null) {
    $email ??= text('Email pengelola', required: true);
    $nama = $this->option('nama') ?: text('Nama', default: 'Pengelola', required: true);
    $sandi = password('Kata sandi (min. 8 karakter)', required: true, validate: fn ($v) => strlen($v) < 8 ? 'Minimal 8 karakter.' : null);
    User::updateOrCreate(['email' => $email], ['name' => $nama, 'password' => $sandi]);
    $this->info("Akun pengelola {$email} siap. Masuk di /admin/masuk");
})->purpose('Membuat atau mereset akun pengelola admin');
