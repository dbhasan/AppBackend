<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class FloorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('floors')->insert([
            ['id' => 1, 'chamber_id' => 1, 'name' => 'চেম্বার ১ ফ্লোর ১'],
            ['id' => 2, 'chamber_id' => 1, 'name' => 'চেম্বার ১ ফ্লোর ২'],
            ['id' => 3, 'chamber_id' => 1, 'name' => 'চেম্বার ১ ফ্লোর ৩'],
            ['id' => 4, 'chamber_id' => 1, 'name' => 'চেম্বার ১ ফ্লোর ৪'],
            ['id' => 5, 'chamber_id' => 1, 'name' => 'চেম্বার ১ ফ্লোর ৫'],

            ['id' => 6, 'chamber_id' => 2, 'name' => 'চেম্বার ২ ফ্লোর ১'],
            ['id' => 7, 'chamber_id' => 2, 'name' => 'চেম্বার ২ ফ্লোর ২'],
            ['id' => 8, 'chamber_id' => 2, 'name' => 'চেম্বার ২ ফ্লোর ৩'],
            ['id' => 9, 'chamber_id' => 2, 'name' => 'চেম্বার ২ ফ্লোর ৪'],
            ['id' => 10, 'chamber_id' => 2, 'name' => 'চেম্বার ২ ফ্লোর ৫'],
        ]);

    }
}
