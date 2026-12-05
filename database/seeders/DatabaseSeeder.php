<?php

namespace Database\Seeders;

use App\Models\BillingPackage;
use App\Models\Computer;
use App\Models\FnbItem;
use App\Models\PcCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun User (Admin, Operator, & Member)
        User::firstOrCreate(
            ['email' => 'admin@warnet.test'],
            [
                'name' => 'Admin Warnet',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator@warnet.test'],
            [
                'name' => 'Operator Warnet',
                'role' => 'operator',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'member@warnet.test'],
            [
                'name' => 'Dava Member',
                'phone' => '081234567890',
                'role' => 'member',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        // 2. Kategori PC
        $reguler = PcCategory::firstOrCreate(
            ['name' => 'Reguler'],
            [
                'hourly_rate' => 5000,
                'member_hourly_rate' => 4000,
                'description' => 'PC gaming standar untuk game online populer, browsing, dan tugas.',
            ]
        );

        $vip = PcCategory::firstOrCreate(
            ['name' => 'VIP 240Hz'],
            [
                'hourly_rate' => 8000,
                'member_hourly_rate' => 6800,
                'description' => 'PC gaming performa tinggi dengan monitor 240Hz dan gear esports.',
            ]
        );

        // 3. Unit Komputer (8 unit: PC-01..PC-05 Reguler, VIP-01..VIP-03 VIP 240Hz)
        for ($i = 1; $i <= 5; $i++) {
            $number = sprintf('PC-%02d', $i);
            Computer::firstOrCreate(
                ['pc_number' => $number],
                [
                    'pc_category_id' => $reguler->id,
                    'specs' => 'Intel Core i5-12400F, RTX 3060 12GB, RAM 16GB, Monitor 144Hz',
                    'status' => $i === 5 ? 'maintenance' : 'available',
                ]
            );
        }

        for ($i = 1; $i <= 3; $i++) {
            $number = sprintf('VIP-%02d', $i);
            Computer::firstOrCreate(
                ['pc_number' => $number],
                [
                    'pc_category_id' => $vip->id,
                    'specs' => 'Intel Core i7-13700K, RTX 4070 12GB, RAM 32GB, Monitor 240Hz',
                    'status' => 'available',
                ]
            );
        }

        // 4. Paket Billing (4 paket)
        $packages = [
            [
                'pc_category_id' => $reguler->id,
                'name' => 'Paket 3 Jam Reguler',
                'duration_minutes' => 180,
                'price' => 13000,
                'is_active' => true,
            ],
            [
                'pc_category_id' => $reguler->id,
                'name' => 'Paket 5 Jam Reguler',
                'duration_minutes' => 300,
                'price' => 20000,
                'is_active' => true,
            ],
            [
                'pc_category_id' => $vip->id,
                'name' => 'Paket 3 Jam VIP',
                'duration_minutes' => 180,
                'price' => 21000,
                'is_active' => true,
            ],
            [
                'pc_category_id' => $vip->id,
                'name' => 'Paket Begadang 6 Jam VIP',
                'duration_minutes' => 360,
                'price' => 38000,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            BillingPackage::firstOrCreate(
                [
                    'pc_category_id' => $package['pc_category_id'],
                    'name' => $package['name'],
                ],
                $package
            );
        }

        // 5. Menu F&B (6 menu)
        $fnbItems = [
            [
                'name' => 'Indomie Goreng Telur',
                'category' => 'makanan',
                'price' => 12000,
                'stock' => 30,
            ],
            [
                'name' => 'Nasi Goreng Spesial',
                'category' => 'makanan',
                'price' => 18000,
                'stock' => 20,
            ],
            [
                'name' => 'Es Teh Manis',
                'category' => 'minuman',
                'price' => 5000,
                'stock' => 50,
            ],
            [
                'name' => 'Kopi Hitam',
                'category' => 'minuman',
                'price' => 6000,
                'stock' => 40,
            ],
            [
                'name' => 'Air Mineral',
                'category' => 'minuman',
                'price' => 4000,
                'stock' => 60,
            ],
            [
                'name' => 'Kentang Goreng',
                'category' => 'snack',
                'price' => 10000,
                'stock' => 25,
            ],
        ];

        foreach ($fnbItems as $item) {
            FnbItem::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
