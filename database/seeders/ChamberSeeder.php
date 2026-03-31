<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChamberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chambers')->insert([
            ['id' => 1, 'name' => 'চেম্বার ১'],
            ['id' => 2, 'name' => 'চেম্বার ২'],
        ]);

    }
}
