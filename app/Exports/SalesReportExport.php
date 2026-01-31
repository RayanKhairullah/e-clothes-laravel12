<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = collect($data);
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Period',
            'Total Orders',
            'Turnover (IDR)',
            'Gross Profit (IDR)',
            'Margin (%)'
        ];
    }

    public function map($row): array
    {
        $margin = $row['turnover'] > 0 ? ($row['profit'] / $row['turnover']) * 100 : 0;
        
        return [
            $row['label'],
            $row['order_count'],
            $row['turnover'],
            $row['profit'],
            number_format($margin, 1) . '%'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
