<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) return;
        $cars = [
            ['X01', 'Xenia', 7, 325000],
            ['A01', 'Avanza', 7, 350000],
            ['B01', 'Brio', 5, 250000],
        ];
        foreach ($cars as [$code, $model, $seats, $rate]) {
            Car::firstOrCreate(['code' => $code], [
                'plate_no' => 'DEMO-' . $code,
                'model' => $model,
                'seats' => $seats,
                'transmission' => 'A',
                'daily_rate' => $rate,
                'is_active' => true,
            ]);
        }
    }
}
