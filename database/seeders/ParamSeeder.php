<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Param;

class ParamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Param::create(['receipt'=>1,'payment'=>1, 'journal'=>1,	'contra'=>1]);

    }
}
