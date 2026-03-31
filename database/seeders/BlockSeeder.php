<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class BlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blocks')->insert([
            // চেম্বার ১
            ['chamber_id' => 1, 'floor_id' => 1, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 1, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 1, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 1, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 1, 'floor_id' => 2, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 2, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 2, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 2, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 1, 'floor_id' => 3, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 3, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 3, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 3, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 1, 'floor_id' => 4, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 4, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 4, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 4, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 1, 'floor_id' => 5, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 5, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 5, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 1, 'floor_id' => 5, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            // চেম্বার ২
            ['chamber_id' => 2, 'floor_id' => 6, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 6, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 6, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 6, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 2, 'floor_id' => 7, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 7, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 7, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 7, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 2, 'floor_id' => 8, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 8, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 8, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 8, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 2, 'floor_id' => 9, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 9, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 9, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 9, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],

            ['chamber_id' => 2, 'floor_id' => 10, 'name' => 'ব্লক এ', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 10, 'name' => 'ব্লক বি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 10, 'name' => 'ব্লক সি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
            ['chamber_id' => 2, 'floor_id' => 10, 'name' => 'ব্লক ডি', 'capacity' => 100, 'stock' => 0, 'balance' => 100],
        ]);

    }
}
