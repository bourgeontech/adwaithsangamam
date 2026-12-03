<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            DevoteeTableSeeder::class,
            UserSeeder::class,
            AccountGroupSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            DenominationSeeder::class,
            ParamSeeder::class,
            SettingSeeder::class,
            InventorySeeder::class,
            ProfileSeeder::class,
            BranchSeeder::class,
            WarehouseSeeder::class,
        ]);
    }
}
