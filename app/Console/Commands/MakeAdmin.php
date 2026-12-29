<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'bookstore:admin {email} {--name=Administrator} {--password=}';

    protected $description = 'Create (or update) an administrator account for the admin portal';

    public function handle(): int
    {
        $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');

        if (strlen((string) $password) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $this->argument('email')],
            ['name' => $this->option('name'), 'password' => Hash::make($password), 'role' => 'admin']
        );

        $this->info('Admin ready. Sign in at /admin/login');

        return self::SUCCESS;
    }
}
