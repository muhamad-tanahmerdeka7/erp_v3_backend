<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GoodReceipt;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@erp.com',
                'password' => Hash::make('password'),
                'employee_id' => 'ADMIN001',
                'role_id' => 1,
                'department' => 'IT',
                'position' => 'System Admin',
                'is_active' => true,
            ],
            [
                'name' => 'Staff Production',
                'email' => 'production@erp.com',
                'password' => Hash::make('password'),
                'employee_id' => 'PROD001',
                'role_id' => 2,
                'department' => 'Production',
                'position' => 'Production Staff',
                'is_active' => true,
            ],
            [
                'name' => 'Quality Control',
                'email' => 'qc@erp.com',
                'password' => Hash::make('password'),
                'employee_id' => 'QC001',
                'role_id' => 3,
                'department' => 'Quality',
                'position' => 'QC Inspector',
                'is_active' => true,
            ],
            [
                'name' => 'Logistik',
                'email' => 'logistik@erp.com',
                'password' => Hash::make('password'),
                'employee_id' => 'LOG001',
                'role_id' => 4,
                'department' => 'Logistics',
                'position' => 'Logistics Staff',
                'is_active' => true,
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@erp.com',
                'password' => Hash::make('password'),
                'employee_id' => 'MGR001',
                'role_id' => 5,
                'department' => 'Management',
                'position' => 'Department Manager',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            // Menggunakan updateOrCreate untuk menghindari Duplicate Entry
            User::updateOrCreate(
                ['employee_id' => $userData['employee_id']], // Cek berdasarkan kolom ini
                $userData // Data yang akan diinput atau diupdate
            );
        }

        // ---------------------------------------------------------
        // EKSEKUSI FACTORY GOOD RECEIPT
        // ---------------------------------------------------------
        // Membuat 15 Data Good Receipt, masing-masing dengan 3 Items
        GoodReceipt::factory()
            ->count(15)
            ->hasItems(3)
            ->create();

        // ---------------------------------------------------------
        // EKSEKUSI BATCH ORDER SEEDER
        // ---------------------------------------------------------
        // Memanggil seeder BatchOrder yang baru kita buat
        $this->call([
            BatchOrderSeeder::class,
        ]);
    }
}