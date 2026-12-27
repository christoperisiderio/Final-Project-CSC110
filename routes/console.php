<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('portfolio:owner {--if-missing}', function () {
    if (User::where('is_owner', true)->exists()) {
        if ($this->option('if-missing')) {
            return 0;
        }
        $this->error('An owner already exists.');

        return 1;
    }
    $user = new User;
    $user->name = 'Christoper Isiderio';
    $user->email = strtolower(text('Owner email', validate: 'required|email|max:254|unique:users,email'));
    $user->password = password('Owner password', validate: 'required|min:12|max:72');
    $user->email_verified_at = now();
    $user->is_owner = true;
    $user->save();
    $this->info('Owner created.');
})->purpose('Create the single portfolio owner');
