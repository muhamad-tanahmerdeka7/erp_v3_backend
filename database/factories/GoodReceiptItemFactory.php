<?php

namespace Database\Factories;

use App\Models\GoodReceipt;
use App\Models\GoodReceiptItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GoodReceiptItem>
 */
class GoodReceiptItemFactory extends Factory
{
    protected $model = GoodReceiptItem::class;

    public function definition(): array
    {
        return [
            // Otomatis membuatkan Good Receipt induk jika tidak diset saat dipanggil
            'good_receipt_id' => GoodReceipt::factory(),
            
            // Tambahan field sesuai migration Items
            'product'         => 'PRD-' . $this->faker->numerify('###'),
            'material_name'   => $this->faker->randomElement(['Semen Portland', 'Besi Beton 12mm', 'Kabel Tembaga 5m', 'Pipa PVC 2 Inch', 'Cat Tembok Putih']),
            
            'qty'             => $this->faker->randomFloat(2, 10, 500), // Pakai randomFloat karena di database decimal(12,2)
            
            'location'        => 'Rack ' . strtoupper($this->faker->randomLetter()) . '-' . $this->faker->numberBetween(1, 10),
            'batch'           => 'BCH-' . $this->faker->numerify('####'),
            
            'temperature'     => $this->faker->randomFloat(2, 20, 25),
            'expired_date'    => $this->faker->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            
            'remarks'         => $this->faker->sentence(),
        ];
    }
}