<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('laundry:buat-akun-staf {email} {--role=pekerja}', function () {
    $data = [
        'email' => $this->argument('email'),
        'role' => $this->option('role'),
        'name' => $this->ask('Nama akun'),
        'password' => $this->secret('Kata sandi'),
    ];

    $validator = Validator::make($data, [
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PEKERJA])],
        'name' => ['required', 'string', 'max:100'],
        'password' => ['required', 'string', Password::defaults()],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    $user = new User($validator->safe()->only(['email', 'name', 'password']));
    $user->role = $data['role'];
    $user->save();

    $this->info('Akun '.$user->roleLabel().' berhasil dibuat.');

    return 0;
})->purpose('Membuat akun admin atau pekerja');
