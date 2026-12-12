<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $username = env('ADMINPANEL_USERNAME');
        $email = env('ADMINPANEL_EMAIL');
        $password = env('ADMINPANEL_PASSWORD');

        if(!$username || !$password){
            $this->command->error('Admin username or password is not set in the .env file.');
            return;
        }
        $admin = User::firstOrNew(["email"=>$email]);

        $admin->forceFill([
            'username' => env('ADMINPANEL_USERNAME', 'AdminTest'),
            'email' => env('ADMINPANEL_EMAIL', 'AdminTest@gmail.com'),
            'password' => Hash::make($password),
            'role'=>UserRole::ADMIN,
            'email_verified_at' => now(),
        ]);
        $admin->save();
    }
}
