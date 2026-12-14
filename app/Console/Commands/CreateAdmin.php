<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--reset : Replace the email and password of the existing admin}';

    protected $description = 'Create the admin user, or reset a forgotten password with --reset';

    public function handle(): int
    {
        $admin = User::first();

        if ($admin && ! $this->option('reset')) {
            $this->error('There is already an admin. Run "php artisan admin:create --reset" to change the email and password.');

            return self::FAILURE;
        }

        $input = [
            'name' => $this->ask('Name', $admin?->name ?? 'Admin'),
            'email' => $this->ask('Email', $admin?->email),
            'password' => $this->secret('Password (at least 10 characters)'),
            'password_confirmation' => $this->secret('Type the password again'),
        ];

        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(10)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        ($admin ?? new User)->fill($validator->safe()->only('name', 'email', 'password'))->save();

        $this->info('Done. Log in at '.route('admin.login'));

        return self::SUCCESS;
    }
}
