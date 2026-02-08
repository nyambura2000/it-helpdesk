<?php

namespace Database\Seeders;

use App\Models\TicketCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TicketCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Temporarily disable foreign key constraints
        Schema::disableForeignKeyConstraints();

        // Clear existing data safely
        DB::table('ticket_categories')->truncate();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();

        // Define categories with descriptions
        $categories = [
            [
                'name' => 'Hardware',
                'description' => 'Issues related to computer hardware, peripherals, and physical devices',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Software',
                'description' => 'Problems with software applications, installation, updates, and compatibility',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Network',
                'description' => 'Connectivity issues, internet access, VPN, Wi-Fi, and network configuration',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Email',
                'description' => 'Email client setup, sending/receiving issues, spam filtering, and mailbox problems',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Account Access',
                'description' => 'Password resets, login issues, account lockouts, and user access management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Printing',
                'description' => 'Printer setup, printing errors, network printers, and print quality issues',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Security',
                'description' => 'Virus/malware removal, security software, firewall, and security compliance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mobile Device',
                'description' => 'Smartphone, tablet, mobile app, and mobile email configuration issues',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Database',
                'description' => 'Database access, queries, performance issues, and data-related problems',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Server',
                'description' => 'Server maintenance, performance issues, backups, and server access',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Website',
                'description' => 'Website errors, content updates, hosting issues, and domain management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Training',
                'description' => 'Software training, system orientation, and user education requests',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Procurement',
                'description' => 'Hardware/software purchase requests, approvals, and asset management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'VoIP/Telephony',
                'description' => 'Phone system, voicemail, call quality, and teleconference setup',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Other',
                'description' => 'General IT requests or issues that don\'t fit into other categories',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert categories
        DB::table('ticket_categories')->insert($categories);

        $this->command->info('✅ Ticket categories seeded successfully!');
    }
}