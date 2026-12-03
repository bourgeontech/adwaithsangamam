<?php

namespace App\Imports;

use App\Models\Brand;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToModel;

class BrandImport implements ToModel,WithHeadingRow
{
   
    public function model(array $row)
    {
        
        return new Brand([
                        'name' => $row['name'],
                    ]);
    }
}
