<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Scheduler: runs users:flag-old every minute while "php artisan schedule:work" is running.
// (Spring equivalent: @Scheduled(cron = "0 * * * * *") on a method.)
Schedule::command('users:flag-old --minutes=2')->everyMinute();

// Small terminal commands for managing roles WITHOUT logging in,
// e.g. to create the very first admin. Run with "php artisan <name>".
// (Spring equivalent: a CommandLineRunner or a small admin CLI.)

// php artisan app:users  -> prints every user and their role
Artisan::command('app:users', function () {
    $this->table(
        ['ID', 'Name', 'Email', 'Role'],
        User::orderBy('id')->get(['id', 'name', 'email', 'role'])->toArray()
    );
})->purpose('List all users and their roles');

// php artisan app:set-role mnk@gmail.com admin  -> changes one user's role
Artisan::command('app:set-role {email} {role}', function (string $email, string $role) {
    if (! in_array($role, ['user', 'admin'])) {
        $this->error("Role must be 'user' or 'admin'.");
        return 1;
    }

    $user = User::where('email', $email)->first();
    if (! $user) {
        $this->error("No user with email {$email}.");
        return 1;
    }

    $user->role = $role; // direct assignment: fine even though 'role' is not #[Fillable]
    $user->save();
    $this->info("{$user->email} is now '{$role}'.");
})->purpose("Set a user's role (user or admin)");
