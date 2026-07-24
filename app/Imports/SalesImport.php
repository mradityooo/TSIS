<?php

namespace App\Imports;

use App\Models\SalesData;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;


class SalesImport implements ToModel, WithStartRow, WithCalculatedFormulas
{
    public function startRow(): int
    {
        return 5;
    }

    public function model(array $row)
    {
        
        // skip row kosong
        if (
            empty($row[1]) &&
            empty($row[2]) &&
            empty($row[3])
        ) {
            return null;
        }

        $qty = is_numeric($row[8] ?? null)
            ? (int) $row[8]
            : 0;

        $amountIdr = is_numeric($row[10] ?? null)
            ? (float) $row[10]
            : 0;

        // Sementara belum ada kolom Hedging Rate di Excel
        $hedgingRate = 0;

        $amountUsd = 0;

        if ($hedgingRate > 0) {
            $amountUsd = ($amountIdr * $qty) / $hedgingRate;
        }

        $amountUsd = 0;

        if ($hedgingRate > 0) {
            $amountUsd = ($amountIdr * $qty) / $hedgingRate;
        }

        return new SalesData([

            'sales_leader'       => $row[1] ?? null,
            'area'               => $row[2] ?? null,
            'ppsr'               => $row[3] ?? null,
            'end_dest'           => $row[4] ?? null,
            'customer'           => $row[5] ?? null,
            'pp_st'              => $row[6] ?? null,
            'model'              => $row[7] ?? null,

            'possible_invoice'   => is_numeric($row[8] ?? null)
                ? (int)$row[8]
                : 0,

            'top_down'           => is_numeric($row[9] ?? null)
                ? (int)$row[9]
                : 0,

            'amount' => is_numeric($row[10] ?? null)
                ? (int) $row[10]
                : 0,

            'hedging_rate' => $hedgingRate,
            'amount_usd' => $amountUsd,

            'top'                => $row[11] ?? null,

            'status'             => $row[12] ?? 'pending',

            'serial_number'      => $row[13] ?? null,
            'update'             => $row[14] ?? null,
            'confidence_level'   => $row[15] ?? null,
            'target_invoice'     => $row[16] ?? null,

            'gp_percent'         => $row[17] ?? null,

            'gp_value' => isset($row[18])
                ? (float) $row[18]
                : 0,

            'np_percent'         => $row[19] ?? null,
            'week'               => $row[20] ?? null,


            'branch_head_leader' => $row[21] ?? null,
            'by_region'          => $row[22] ?? null,
        ]);
    }
}