<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;


class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Branch::create(['name' => 'Bourgeon','address_line_1' => 'UL Cyberpark','address_line_2' => 'Thondayad','city' => 'Calicut','state' => 'kerala','pincode' => '673001','landline' => '0495223344','mobile' => '9876543211','email' => 'bourgeon@gmail.com',]);


    }
}
