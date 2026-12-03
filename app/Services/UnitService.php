<?php
namespace App\Services;
use Carbon\Carbon;
use App\Models\InventoryUnit;

class UnitService 
{
    public function findConversionRatio($unit1_id, $unit2_id) {
        
        // Purchase unit and its base unit
        $unit1 = InventoryUnit::find($unit1_id);
        $base_unit1 = InventoryUnit::find($unit1->base_unit_id);
        $conversionRatio1 = $unit1->conversion_ratio;
        $baseUnitConversionRatio1 = $base_unit1->conversion_ratio;
        $unit1ToBaseRatio = $conversionRatio1 / $baseUnitConversionRatio1;

        // Product unit and its base unit
        $unit2 = InventoryUnit::find($unit2_id);
        $base_unit2 = InventoryUnit::find($unit2->base_unit_id);
        $conversionRatio2 = $unit2->conversion_ratio;
        $baseUnitConversionRatio2 = $base_unit2->conversion_ratio;
        $unit2ToBaseRatio = $conversionRatio2 / $baseUnitConversionRatio2;

        // Conversion ratio of purchase unit to product unit
        $conversionRatio = $unit2ToBaseRatio / $unit1ToBaseRatio;

        return $conversionRatio;
    }

    public function getConvertedQty($qty, $ratio) {
        $result = $qty/$ratio;
        return $result;
    }
}
?>