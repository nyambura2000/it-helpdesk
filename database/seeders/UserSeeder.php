<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing users (except the first admin if exists)
        User::where('id', '>', 1)->delete();

        // Create main admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@helpdesk.test'],
            [
                'name' => 'System Administrator',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'role' => 'admin', // Matches your ENUM
                'department' => 'IT Department',
                'phone' => '+1234567890',
                'remember_token' => Str::random(10),
            ]
        );

        // Create IT Support/Operator users
        $itSupportUsers = [
            [
                'name' => 'John Techsupport',
                'email' => 'john.support@helpdesk.test',
                'role' => 'it_support', // Matches your ENUM
                'department' => 'IT Support',
                'phone' => '+1234567891',
            ],
            [
                'name' => 'Sarah IT Specialist',
                'email' => 'sarah.it@helpdesk.test',
                'role' => 'it_support', // Matches your ENUM
                'department' => 'IT Support',
                'phone' => '+1234567892',
            ],
            [
                'name' => 'Michael Network Admin',
                'email' => 'michael.network@helpdesk.test',
                'role' => 'it_operator', // Matches your ENUM
                'department' => 'Network Team',
                'phone' => '+1234567893',
            ],
            [
                'name' => 'Lisa Security Analyst',
                'email' => 'lisa.security@helpdesk.test',
                'role' => 'it_operator', // Matches your ENUM
                'department' => 'Security Team',
                'phone' => '+1234567894',
            ],
        ];

        // Create regular users (staff)
        $regularUsers = [
            [
                'name' => 'Alex Johnson',
                'email' => 'alex.j@company.test',
                'role' => 'staff', // Matches your ENUM (default is 'staff')
                'department' => 'Marketing',
                'phone' => '+1234567901',
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.g@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Sales',
                'phone' => '+1234567902',
            ],
            [
                'name' => 'David Chen',
                'email' => 'david.c@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Finance',
                'phone' => '+1234567903',
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.w@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'HR',
                'phone' => '+1234567904',
            ],
            [
                'name' => 'Robert Brown',
                'email' => 'robert.b@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Operations',
                'phone' => '+1234567905',
            ],
            [
                'name' => 'Sophia Martinez',
                'email' => 'sophia.m@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Engineering',
                'phone' => '+1234567906',
            ],
            [
                'name' => 'James Taylor',
                'email' => 'james.t@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Customer Support',
                'phone' => '+1234567907',
            ],
            [
                'name' => 'Olivia Anderson',
                'email' => 'olivia.a@company.test',
                'role' => 'staff', // Matches your ENUM
                'department' => 'Product Management',
                'phone' => '+1234567908',
            ],
        ];

        // Create IT Support users
        foreach ($itSupportUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('support123'),
                    'role' => $userData['role'],
                    'department' => $userData['department'],
                    'phone' => $userData['phone'],
                    'remember_token' => Str::random(10),
                ]
            );
        }

        // Create regular users (staff)
        foreach ($regularUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('user123'),
                    'role' => $userData['role'],
                    'department' => $userData['department'],
                    'phone' => $userData['phone'],
                    'remember_token' => Str::random(10),
                ]
            );
        }

        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('🔑 Default password for all users:');
        $this->command->info('   - Admin: admin123');
        $this->command->info('   - IT Support/Operators: support123');
        $this->command->info('   - Staff: user123');

        // Display summary
        $this->command->table(
            ['ID', 'Name', 'Email', 'Role', 'Department'],
            User::all(['id', 'name', 'email', 'role', 'department'])->toArray()
        );
    }
}