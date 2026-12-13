<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@example.com',
        ]);

        if (!$admin->exists) {
            $admin->name = 'Administrator';
            $admin->password = Hash::make(
                config('app.admin_password')
            );
        }

        $admin->role = 'admin';
        $admin->save();
    }
}