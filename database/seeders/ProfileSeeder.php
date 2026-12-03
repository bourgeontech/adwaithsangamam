<?php

namespace Database\Seeders;

use App\Models\Temple;
use Illuminate\Database\Seeder;


class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Temple::create(['name' => 'Bourgeon','name_locale' => 'Bourgeon','address_line_1' => 'UL Cyberpark','address_line_2' => 'Thondayad','city' => 'Calicut','state' => 'kerala','pincode' => '673001','landline_number' => '0495223344','mobile_number' => '9876543211','email_address' => 'bourgeon@gmail.com',]);


    }
}
