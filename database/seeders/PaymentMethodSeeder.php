<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        PaymentMethod::firstOrCreate(
            ['key' => 'gcash'],
            [
                'name' => 'Gcash',
                'active' => true,
                'qr_path' => null
            ]
        );
    }
}
