<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $adminRole = Role::where('name', 'admin')->first();
        User::updateOrCreate(
            ['email' => 'superadmin@punnyam.com'],
            [
                'name' => 'Superadmin',
                'password' => bcrypt('12345678')
            ]
        )->roles()->attach($adminRole);

    }
}
