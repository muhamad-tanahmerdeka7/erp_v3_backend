<?php

namespace Database\Factories;

use App\Models\BatchOrder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BatchOrderFactory extends Factory
{
    /**
     * Tentukan Model yang terkait dengan factory ini.
     */
    protected $model = BatchOrder::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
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

        return [
            // Generate nomor urut random yang unik
            'order_number'    => '001100010' . $this->faker->unique()->numerify('###'),
            'material'        => $this->faker->randomElement(['B-', 'C-', 'A-']) . $this->faker->randomNumber(5, true),
            'plant'           => 'B001',
            'product'         => $this->faker->randomElement($products), // <-- Menggunakan product, bukan description
            'quantity'        => $this->faker->randomFloat(3, 1, 50),
            'uom'             => $this->faker->randomElement(['PAC', 'KG', 'BOX']),
            'date_production' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d'),
            'status'          => 'Pending',
            // batch_number dan expired_date dibiarkan null karena baru dibuat saat diproses
        ];
    }
}