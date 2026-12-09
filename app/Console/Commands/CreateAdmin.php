<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email} {--name=Admin} {--password= : Leave empty to generate a strong random password}';

    protected $description = 'Create (or reset the password of) an admin user for the /admin dashboard';

    public function handle(): int
    {
        $email = strtolower($this->argument('email'));
        $password = $this->option('password') ?: Str::password(20);

        $v = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:10'],
        ]);
        if ($v->fails()) {
            $this->error($v->errors()->first());

            return self::FAILURE;
        }

        $user = User::updateOrCreate(['email' => $email], [
            'name' => $this->option('name'),
            'password' => Hash::make($password),
        ]);

        $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." admin {$email}");
        if (! $this->option('password')) {
            $this->line("Password: {$password}");
            $this->warn('Store it in a password manager — it will not be shown again.');
        }
        $this->line('Login: '.route('admin.login'));

        return self::SUCCESS;
    }
}
