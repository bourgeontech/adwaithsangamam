<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create(['name' => 'Admin','description'=>'Super Admin']);
        Role::create(['name' => 'Accountant','description'=>'Accountant']);
        Role::create(['name' => 'Data Entry','description'=>'Data Entry Operator']);

    }
}
