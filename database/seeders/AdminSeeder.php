<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local') || !$this->command) return;
        $email = 'admin@example.test';
        if (User::where('email', $email)->exists()) {
            $this->command->warn('Email sudah ada. Cek perannya.');
            return;
        }
        $password = Str::random(20);
        $admin = new User();
        $admin->name = 'Admin RentCar';
        $admin->email = $email;
        $admin->password = $password;
        $admin->role = 'admin';
        $admin->save();
        $this->command->info("Sandi lokal sekali tampil: " . $password);
    }
}
