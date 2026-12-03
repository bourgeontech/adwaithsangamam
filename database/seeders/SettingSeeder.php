<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Fiscalyear;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Tax;
use App\Models\TaxSlab;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::create(['billing_screen'=>'A']);

        $fiscalyear = Fiscalyear::create([
            'data' => '2023-2024',
        ]);

        $tax = Tax::create([
            'name' => 'GST',
        ]);

        $taxSlab = TaxSlab::create([
            'slab' => '10', 
            'tax_id' => $tax->id,
        ]);

        $currency = Currency::create([
            'name' => 'INR',
            'symbol' => '₹',
        ]);

        Setting::first()->update([
            'current_financial_year'=>$fiscalyear->id,
            'default_tax' => $tax->id,
            'default_currency' => $currency->id,
        
        ]);

    }
}
