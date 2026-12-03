<?php

namespace App\Imports;

use App\Models\InventoryCategory;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToModel;

class CategoryImport implements ToModel,WithHeadingRow
{
   
    public function model(array $row)
    {
        
        return new InventoryCategory([
                        'name' => $row['name'],
                    ]);
    }
}
