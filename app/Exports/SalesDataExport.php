<?php

namespace App\Exports;

use App\Models\SalesData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesDataExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithEvents
{
    public function collection()
    {
        return SalesData::select(
            'sales_leader',
            'area',
            'ppsr',
            'end_dest',
            'customer',
            'pp_st',
            'model',
            'possible_invoice',
            'top_down',
            'amount',
            'top',
            'status',
            'serial_number',
            'update',
            'confidence_level',
            'target_invoice',
            'gp_percent',
            'gp_value',
            'np_percent',
            'week',
            'branch_head_leader',
            'by_region'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Sales Leader',
            'Area',
            'PPSR Name',
            'End Destination',
            'Customer Name',
            'PP/ST3/ST5',
            'Model',
            'Possible Invoice',
            'Top Down 20 Ton',
            'Amount',
            'TOP',
            'Status',
            'Serial Number',
            'Update',
            'Confidence Level',
            'Target Invoice',
            '% GP',
            'Value GP',
            '% NP',
            'Week',
            'Branch Head Leader',
            'By Region',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'FFD700'
                    ]
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

            

                $sheet = $event->sheet->getDelegate();

                $lastColumn = 'V';
                $lastRow = $sheet->getHighestRow();

                // Border semua tabel
                $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Wrap text
                $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
                    ->getAlignment()
                    ->setWrapText(true);

                // Center header
                $sheet->getStyle("A1:{$lastColumn}1")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Freeze header
                $sheet->freezePane('A2');

                // Filter
                $sheet->setAutoFilter("A1:{$lastColumn}1");

                // Warna kolom tertentu
                $sheet->getStyle("Q2:Q{$lastRow}")
                    ->getFont()
                    ->getColor()
                    ->setRGB('FF0000');

                for ($i = 2; $i <= $lastRow; $i++) {

    $status = strtolower($sheet->getCell("L{$i}")->getValue());

    // APPROVED = hijau
    if (str_contains($status, 'approved')) {

        $sheet->getStyle("A{$i}:V{$i}")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('C6EFCE');

    }

    // PARTIAL = kuning
    elseif (str_contains($status, 'partial')) {

        $sheet->getStyle("A{$i}:V{$i}")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('FFF2CC');

    }
}

                // Tinggi row header
                $sheet->getRowDimension(1)->setRowHeight(30);
            },
        ];
    }
}