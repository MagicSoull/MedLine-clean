<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $admin = User::firstOrNew(['login' => 'administrator']);
        if ($admin->exists) {
            return; // Never modify an existing account or overwrite a changed password.
        }

        $admin->forceFill([
            'login' => 'administrator',
            'name' => 'Администратор',
            'email' => 'administrator@medline.test',
            'password' => 'administrator',
            'role' => 'admin',
        ])->save();
    }
}
