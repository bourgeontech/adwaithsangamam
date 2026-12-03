<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;


class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Warehouse::create(['name' => 'Bourgeon','warehouse_no' => '101','branch_id' => '1','registration_date' => '2023-11-03','address_line_1' => 'UL Cyberpark','address_line_2' => 'Thondayad','city' => 'Calicut','state' => 'kerala','pincode' => '673001','landline' => '0495223344','mobile' => '9876543211','email' => 'bourgeon@gmail.com',]);


    }
}
