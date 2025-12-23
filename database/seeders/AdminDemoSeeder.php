<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@sjm.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@sjm.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'role' => 'manager',
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@sjm.com'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        SystemLog::create([
            'level' => 'info',
            'module' => 'authentication',
            'action' => 'login_success',
            'message' => 'Admin user logged in successfully',
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.1',
        ]);

        SystemLog::create([
            'level' => 'info',
            'module' => 'system',
            'action' => 'database_seeded',
            'message' => 'Demo data seeded successfully',
            'metadata' => [
                'users_created' => 3,
                'timestamp' => now()->toISOString(),
            ],
        ]);

        SystemLog::create([
            'level' => 'warning',
            'module' => 'security',
            'action' => 'login_failed',
            'message' => 'Failed login attempt detected',
            'metadata' => [
                'email' => 'unknown@example.com',
                'attempts' => 3,
            ],
            'ip_address' => '192.168.1.100',
        ]);

        Notification::notify(
            $admin->id,
            'Welcome to SJM Admin',
            'Your admin account has been created successfully. You now have access to all system features.',
            'info'
        );

        Notification::notify(
            $admin->id,
            'System Initialized',
            'The Secure Jewellery Management system has been set up and is ready to use.',
            'info'
        );

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Admin: admin@sjm.com / password');
        $this->command->info('Manager: manager@sjm.com / password');
        $this->command->info('Staff: staff@sjm.com / password');
    }
}
