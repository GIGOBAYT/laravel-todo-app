<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем тестового пользователя
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Можно также создать несколько тестовых задач
        \App\Models\Task::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        $this->command->info('Test user created:');
        $this->command->info('Email: test@example.com');
        $this->command->info('Password: password');
    }
}