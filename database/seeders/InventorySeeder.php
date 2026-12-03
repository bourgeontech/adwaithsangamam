<?php

namespace Database\Seeders;

use App\Models\InventoryCategory;
use App\Models\InventoryUnit;
use App\Models\Product;
use Illuminate\Database\Seeder;


class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        InventoryCategory::create(['name' => 'Electronics']);
        InventoryUnit::create(['name' => 'nos','symbol' => 'nos','is_base_unit' => '1','base_unit_id' => '1','conversion_ratio' => '1']);
        Product::create(['name' => 'Mobile','name_locale' => 'Mobile','code' => '11','rate' => '10000','markup_percentage' => '10','unit_id' => '1','category_id' => '1','tax_per' => '10','reorder_level' => '10']);


    }
}
