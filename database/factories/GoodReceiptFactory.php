<?php

namespace Database\Factories;

use App\Models\GoodReceipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GoodReceipt>
 */
class GoodReceiptFactory extends Factory
{
    protected $model = GoodReceipt::class;

    public function definition(): array
    {
        return [
            // Membuat GR Number unik seperti: GR-20260520-0001
            'gr_number'         => 'GR-' . now()->format('Ymd') . '-' . $this->faker->unique()->numerify('####'),
            
            // PERBAIKAN: Ubah date_production menjadi production_date sesuai database
            'production_date'   => $this->faker->dateTimeBetween('-1 month', '-1 week')->format('Y-m-d'),
            
            // Tambahan field sesuai migration Header GR
            'delivery_date'     => $this->faker->dateTimeBetween('-1 week', 'now')->format('Y-m-d'),
            'posting_date'      => now()->format('Y-m-d'),
            
            'vehicle_code'      => $this->faker->randomElement(['TRUCK-01', 'TRUCK-02', 'VAN-A', 'PICKUP-X']),
            'license_plate'     => $this->faker->regexify('[A-Z]{1,2} [0-9]{3,4} [A-Z]{1,3}'),
            'driver_name'       => $this->faker->name(),
            
            'warehouse'         => $this->faker->randomElement(['Main Warehouse', 'Warehouse A', 'Transit Gudang']),
            'material_document' => 'DOC-' . $this->faker->unique()->numerify('#####'),
            'logistic_pic'      => $this->faker->name(),
            
            'temperature_1'     => $this->faker->randomFloat(2, 20, 25),
            'temperature_2'     => $this->faker->randomFloat(2, 20, 25),
            'temperature_3'     => $this->faker->randomFloat(2, 20, 25),
            
            'remarks'           => $this->faker->sentence(),
        ];
    }
}