<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AccountGroup;

class AccountGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountGroup::insert([
            [
                "id" => 1,
                "name" => 'Default Group',
                "parent_group_id" => 0,
                "is_deletable" => 0
            ],
            [
                "id" => 2,
                "name" => 'Assets',
                "parent_group_id" => 1,
                "is_deletable" => 0
            ],
            [
                "id" => 3,
                "name" => 'Liabilities',
                "parent_group_id" => 1,
                "is_deletable" => 0
            ],
            [
                "id" => 4,
                "name" => 'Income',
                "parent_group_id" => 1,
                "is_deletable" => 0
            ],
            [
                "id" => 5,
                "name" => 'Expense',
                "parent_group_id" => 1,
                "is_deletable" => 0
            ],
            [
                "id" => 6,
                "name" => 'Fixed Assets',
                "parent_group_id" => 2,
                "is_deletable" => 0
            ],
            [
                "id" => 7,
                "name" => 'Direct Income',
                "parent_group_id" => 4,
                "is_deletable" => 0
            ],
            [
                "id" => 8,
                "name" => 'Indirect Income',
                "parent_group_id" => 4,
                "is_deletable" => 0
            ],
            [
                "id" => 9,
                "name" => 'Direct Expense',
                "parent_group_id" => 5,
                "is_deletable" => 0
            ],
            [
                "id" => 10,
                "name" => 'Indirect Expense',
                "parent_group_id" => 5,
                "is_deletable" => 0
            ],
            [
                "id" => 11,
                "name" => 'Sales Accounts',
                "parent_group_id" => 4,
                "is_deletable" => 0
            ],
            [
                "id" => 12,
                "name" => 'Current Assets',
                "parent_group_id" => 2,
                "is_deletable" => 0
            ],
            [
                "id" => 13,
                "name" => 'Current Liabilities',
                "parent_group_id" => 3,
                "is_deletable" => 0
            ],
            [
                "id" => 14,
                "name" => 'Sundry Creditors',
                "parent_group_id" => 13,
                "is_deletable" => 0
            ],
            [
                "id" => 15,
                "name" => 'Sundry Debtors',
                "parent_group_id" => 12,
                "is_deletable" => 0
            ],
            [
                "id" => 16,
                "name" => 'Bank Accounts',
                "parent_group_id" => 12,
                "is_deletable" => 0
            ],
            [
                "id" => 17,
                "name" => 'Cash Accounts',
                "parent_group_id" => 12,
                "is_deletable" => 0
            ],
            [
                "id" => 18,
                "name" => 'Purchase Accounts',
                "parent_group_id" => 5,
                "is_deletable" => 0
            ],
            
        ]);
    }
}
