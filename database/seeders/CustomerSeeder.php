<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '0712345678',
                'card_number' => 'CST-' . Str::upper(Str::random(6)),
                'favorite_jewellers' => json_encode(['Tiffany & Co', 'Cartier']),
                'created_by' => 2, // CR user ID
            ],
            [
                'name' => 'Sarah Smith',
                'email' => 'sarah@example.com',
                'phone' => '0723344556',
                'card_number' => 'CST-' . Str::upper(Str::random(6)),
                'favorite_jewellers' => json_encode(['Pandora', 'Swarovski']),
                'created_by' => 2,
            ],
            [
                'name' => 'David Johnson',
                'email' => 'david@example.com',
                'phone' => '0734455667',
                'card_number' => 'CST-' . Str::upper(Str::random(6)),
                'favorite_jewellers' => json_encode(['Cartier']),
                'created_by' => 2,
            ],
            [
                'name' => 'Emily Brown',
                'email' => 'emily@example.com',
                'phone' => '0745566778',
                'card_number' => 'CST-' . Str::upper(Str::random(6)),
                'favorite_jewellers' => json_encode(['Pandora', 'Chopard']),
                'created_by' => 2,
            ],
            [
                'name' => 'Michael Davis',
                'email' => 'michael@example.com',
                'phone' => '0756677889',
                'card_number' => 'CST-' . Str::upper(Str::random(6)),
                'favorite_jewellers' => json_encode(['Tiffany & Co']),
                'created_by' => 2,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
