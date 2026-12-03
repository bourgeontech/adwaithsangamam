<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Devotee;
use App\Models\DevoteeLedger;
use App\Models\Ledger;

class DevoteeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $devotee = Devotee::create([
            'name' => 'Walk-In Devotee',
            'mobile' => '0000000000'
        ]);

        $ledger = Ledger::create([
            'name' => $devotee->name.'-'.$devotee->mobile,
            'account_group_id' => 15
        ]);

        DevoteeLedger::create([
           'devotee_id' => $devotee->id,
           'ledger_id' => $ledger->id
        ]);

    }
}
