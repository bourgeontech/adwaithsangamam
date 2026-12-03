<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Denomination;

class DenominationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Denomination::create(['name' => '1000','type'=>'Note']);
        Denomination::create(['name' => '500','type'=>'Note']);
        Denomination::create(['name' => '100','type'=>'Note']);
        Denomination::create(['name' => '50','type'=>'Note']);
        Denomination::create(['name' => '20','type'=>'Note']);
        Denomination::create(['name' => '10','type'=>'Note']);
        Denomination::create(['name' => '5','type'=>'Note']);
        Denomination::create(['name' => '20','type'=>'Coin']);
        Denomination::create(['name' => '10','type'=>'Coin']);
        Denomination::create(['name' => '5','type'=>'Coin']);
        Denomination::create(['name' => '2','type'=>'Coin']);
        Denomination::create(['name' => '1','type'=>'Coin']);
        // Denomination::create(['name' => 'Gold Bar','type'=>'Gold']);
        // Denomination::create(['name' => 'Gold Coin','type'=>'Gold']);
        // Denomination::create(['name' => 'Silver','type'=>'Silver']);
        // Denomination::create(['name' => 'Platinum','type'=>'Platinum']);
        // Denomination::create(['name' => 'Diamond','type'=>'Diamond']);
        // Denomination::create(['name' => 'Others','type'=>'Others']);


    }
}
