<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesData extends Model
{
    protected $fillable = [

    'sales_leader',
    'area',
    'ppsr',
    'end_dest',
    'customer',
    'row_color',
    'pp_st',
    'model',
    'possible_invoice',
    'top_down',
    'amount',
    'hedging_rate',
    'amount_usd',
    'top',
    'status',
    'serial_number',
    'confidence_level',
    'target_invoice',
    
    'gp_percent',
    'gp_value',
    'np_percent',
    'week',
    'branch_head_leader',
    'by_region',
];
}
