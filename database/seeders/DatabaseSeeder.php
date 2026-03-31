<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    private $roles = [
        'Master Admin',
        'Super Admin',
        'Admin',
        'Manager',
        'Account',
        'Sales Person',
    ];


    public function run(): void
    {
        foreach ($this->roles as $role) {
            Role::create(['name' => $role]);
        };

        $this->call([
            UserSeeder::class,
            RightSeeder::class,
            ChamberSeeder::class,
            FloorSeeder::class,
            BlockSeeder::class,
            CustomerSeeder::class,
            SupplierSeeder::class,
        ]);
    }
}
