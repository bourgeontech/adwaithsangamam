<?php

namespace App\Imports;


use App\Models\SupplierProduct;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToModel;

class SupplierProductImport implements ToModel,WithHeadingRow
{

    protected $supplierId;
    protected $valid_from;
    protected $valid_to;

    public function __construct($supplierId, $valid_from, $valid_to)
    {
        $this->supplierId = $supplierId;
        $this->valid_from = $valid_from;
        $this->valid_to = $valid_to;
    }

    public function model(array $row)
    {
        
        return new SupplierProduct([
            'supplier_id'     => $this->supplierId,
            'barcode'         => $row['barcode'],
            'product_code'    => $row['product_code'],
            'product_name'    => $row['product_name'],
            'brand'           => $row['make'],
            'unit'            => $row['unit'],
            'package_size'    => $row['package_size'],
            'price'           => $row['price'], 
            'valid_from'      => $this->valid_from,
            'valid_to'        => $this->valid_to
        ]);
    }
}
