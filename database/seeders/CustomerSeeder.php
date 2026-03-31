<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // সব pricing id নিয়ে আসি

        // যদি pricing table খালি থাকে তাহলে stop করবে
        if (empty($pricingIds)) {
            return;
        }

        for ($i = 0; $i < 50; $i++) {
            Customer::create([
                'name'       => fake()->name(),
                'father'     => fake()->name(),
                'phone'      => fake()->unique()->numerify('01#########'),
                'nid'        => fake()->numerify('#################'),
                'address'    => fake()->address(),
                'status'     => 'Active',
            ]);
        }
    }

}
