<?php 

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProductExcelSheetExport implements FromCollection, WithValidation, WithTitle, WithHeadings, ShouldAutoSize, WithEvents
{
    protected $data;
    protected $dropdownData;

    public function __construct($data, $dropdownData)
    {
        $this->data = $data;
        $this->dropdownData = $dropdownData;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function title(): string
    {
        return 'Products';
    }

    public function headings(): array
    {
        return [
            'Product Code',
            'Product Name',
            // Add more headings as needed
        ];
    }

    public function rules(): array
    {
        return [
            'A2' => 'in:Option 1,Option 2,Option 3', // Define your dropdown options
        ];
    }

    public function customValidationMessages()
    {
        return [
            'A2.in' => 'Invalid selection.',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Set data validation for the dropdown column (e.g., column C)
                $validationRange = 'C2:C' . (count($this->data) + 1);
                $dropdownOptions = ['Option 1', 'Option 2', 'Option 3'];

                $event->sheet->setDataValidation($validationRange, 'List', [
                    'source' => implode(',', $dropdownOptions),
                ]);
            },
        ];
    }
}
