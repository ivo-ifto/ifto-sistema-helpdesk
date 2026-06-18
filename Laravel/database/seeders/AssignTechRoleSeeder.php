<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AssignTechRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'ivopontes@outlook.com';
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = 'tech';
            $user->save();
            $this->command->info("Updated user {$email} to role 'tech'.");
        } else {
            $this->command->warn("User {$email} not found. No changes made.");
        }
    }
}
