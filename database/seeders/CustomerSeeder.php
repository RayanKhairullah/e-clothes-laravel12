<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 123',
                'city' => 'Jakarta',
                'postal_code' => '12190',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '081234567891',
                'address' => 'Jl. Thamrin No. 456',
                'city' => 'Jakarta',
                'postal_code' => '10350',
            ],
            [
                'name' => 'Ahmad Rizki',
                'email' => 'ahmad.rizki@example.com',
                'phone' => '081234567892',
                'address' => 'Jl. Gatot Subroto No. 789',
                'city' => 'Bandung',
                'postal_code' => '40262',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nur@example.com',
                'phone' => '081234567893',
                'address' => 'Jl. Asia Afrika No. 321',
                'city' => 'Bandung',
                'postal_code' => '40111',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567894',
                'address' => 'Jl. Malioboro No. 654',
                'city' => 'Yogyakarta',
                'postal_code' => '55271',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
