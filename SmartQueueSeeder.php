<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Staff;
use App\Models\ServiceType;

class SmartQueueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Run this with: php artisan db:seed --class=SmartQueueSeeder
     */
    public function run()
    {
        // Create Admin User
        Staff::create([
            'staff_name' => 'Admin User',
            'staff_email' => 'admin@kwsp.gov.my',
            'phone_number' => '0123456789',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'status' => 'Logged Out'
        ]);

        // Create Supervisor
        Staff::create([
            'staff_name' => 'Ahmad Supervisor',
            'staff_email' => 'ahmad@kwsp.gov.my',
            'phone_number' => '0123456788',
            'username' => 'ahmad',
            'password' => Hash::make('staff123'),
            'role' => 'Supervisor',
            'status' => 'Logged Out'
        ]);

        // Create Counter Staff
        $counterStaff = [
            ['name' => 'Siti Aisyah', 'email' => 'siti@kwsp.gov.my', 'username' => 'siti'],
            ['name' => 'Muhammad Ali', 'email' => 'ali@kwsp.gov.my', 'username' => 'ali'],
            ['name' => 'Nurul Huda', 'email' => 'nurul@kwsp.gov.my', 'username' => 'nurul'],
            ['name' => 'Hafiz Rahman', 'email' => 'hafiz@kwsp.gov.my', 'username' => 'hafiz'],
        ];

        foreach ($counterStaff as $staff) {
            Staff::create([
                'staff_name' => $staff['name'],
                'staff_email' => $staff['email'],
                'phone_number' => '01234567' . rand(10, 99),
                'username' => $staff['username'],
                'password' => Hash::make('staff123'),
                'role' => 'Counter Staff',
                'status' => 'Logged Out'
            ]);
        }

        // Create Service Types based on KWSP services
        $services = [
            [
                'service_name' => 'Account Inquiry',
                'service_code' => 'INQ',
                'description' => 'General account balance and statement inquiries',
                'estimated_duration' => 10,
                'status' => 'Active'
            ],
            [
                'service_name' => 'Withdrawal Application',
                'service_code' => 'WDR',
                'description' => 'Process withdrawal applications (Age 50, 55, Housing, Education)',
                'estimated_duration' => 20,
                'status' => 'Active'
            ],
            [
                'service_name' => 'Member Registration',
                'service_code' => 'REG',
                'description' => 'New member registration and account opening',
                'estimated_duration' => 15,
                'status' => 'Active'
            ],
            [
                'service_name' => 'i-Akaun Services',
                'service_code' => 'IAK',
                'description' => 'i-Akaun registration, password reset, and related services',
                'estimated_duration' => 10,
                'status' => 'Active'
            ],
            [
                'service_name' => 'Nomination Update',
                'service_code' => 'NOM',
                'description' => 'Update or register nominee information',
                'estimated_duration' => 15,
                'status' => 'Active'
            ],
            [
                'service_name' => 'Document Collection',
                'service_code' => 'DOC',
                'description' => 'Collect processed documents and statements',
                'estimated_duration' => 5,
                'status' => 'Active'
            ],
        ];

        foreach ($services as $service) {
            ServiceType::create($service);
        }

        $this->command->info('Smart Queue System seeded successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('==================');
        $this->command->info('Admin: username=admin, password=admin123');
        $this->command->info('Staff: username=siti/ali/nurul/hafiz, password=staff123');
    }
}
