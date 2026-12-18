<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('admin:create {email?} {--name=}', function () {
    $email = $this->argument('email') ?? $this->ask('Email');
    $name = $this->option('name') ?: $this->ask('Name');
    $password = $this->secret('Password');
    $confirmation = $this->secret('Confirm password');
    $data = ['email' => $email, 'name' => $name, 'password' => $password, 'password_confirmation' => $confirmation];
    $validator = validator($data, ['email' => 'required|email|unique:users,email', 'name' => 'required|string|max:255', 'password' => 'required|string|min:8|confirmed']);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }
    \App\Models\User::create(['email' => $email, 'name' => $name, 'password' => $password, 'isAdmin' => 1]);
    $this->info('Administrator created. Log in through /login.');

    return 0;
})->purpose('Create an administrator with an interactively entered password');
