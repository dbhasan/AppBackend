<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            Supplier::create([
                'name'       => fake()->name(),
                'company'    => fake()->name(),
                'phone'      => fake()->unique()->numerify('01#########'),
                'nid'        => fake()->numerify('#################'),
                'address'    => fake()->address(),
                'status'     => 'Active',
            ]);
        }
    }
}
