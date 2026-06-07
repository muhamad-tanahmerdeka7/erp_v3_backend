<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BatchOrder;
use Faker\Factory as Faker;
use Carbon\Carbon;

class BatchOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Daftar contoh produk agar datanya terlihat relevan dengan WMS
        $products = [
            'BEEF YAKINIKU 1 KG',
            'CHICKEN TERIYAKI 1 KG ( 9 PORSI )',
            'BEEF BLACKPEPPER 500 GR',
            'CHICKEN KATSU ( ISI 10 PCS )',
            'SPICY CHICKEN WINGS 1 KG',
            'BEEF SLICE FAT 1 KG',
            'FRENCH FRIES SHOESTRING 1 KG',
            'CHICKEN NUGGET PREMIUM 500 GR',
            'SAUSAGE BRATWURST 500 GR',
            'MINCED BEEF 1 KG'
        ];

        // Kita buat 65 data dummy agar melebihi batas pagination (50) 
        // sehingga halaman 2 akan muncul.
        for ($i = 1; $i <= 65; $i++) {
            
            $orderNumber = '001100010' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $materialCode = $faker->randomElement(['B-', 'C-', 'A-']) . $faker->randomNumber(5, true);

            BatchOrder::updateOrCreate(
                ['order_number' => $orderNumber], 
                [
                    'material'        => $materialCode,
                    'plant'           => 'B001',
                    'product'         => $faker->randomElement($products), // <-- UBAH DI SINI (Sebelumnya description)
                    'quantity'        => $faker->randomFloat(3, 1, 50),
                    'uom'             => $faker->randomElement(['PAC', 'KG', 'BOX']),
                    'date_production' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d'),
                    'status'          => 'Pending',
                ]
            );
        }
    }
}