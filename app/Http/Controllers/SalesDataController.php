<?php

namespace App\Http\Controllers;

use App\Models\SalesData;
use Illuminate\Http\Request;
use App\Exports\SalesDataExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SalesImport;
use Illuminate\Support\Facades\DB;

class SalesDataController extends Controller
{
    public function index()
    {
        $data = SalesData::orderBy('id', 'asc')->get();
        return view('sales.index', compact('data'));
    }

    public function create()
    {
        return view('sales.create');
    }

    public function bulkDelete(Request $request)
{
    try {

        $ids = $request->input('ids', []);

        SalesData::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}

public function bulkColor(Request $request)
{
    $ids = $request->input('ids', []);
    $color = $request->input('row_color');
    SalesData::whereIn('id', $ids)->update(['row_color' => $color]);
    return response()->json(['success' => true]);
}

public function dashboard()
    {
    $query = SalesData::query();

if(request('sales_leader')){
    $query->where(
        'sales_leader',
        'like',
        '%'.request('sales_leader').'%'
    );
}

if(request('area')){
    $query->where(
        'area',
        'like',
        '%'.request('area').'%'
    );
}

if(request('status')){
    $query->where(
        'status',
        'like',
        '%'.request('status').'%'
    );
}

if (request('confidence_level') == '100') {

    $query->where('confidence_level', '1');

} elseif (request('confidence_level') == 'not100') {

    $query->where('confidence_level', '<>', '1');

}

$data = $query
    ->orderBy('id','asc')
    ->get();

$total = (clone $query)->sum('amount');

$count = (clone $query)->count();

$totalPossibleInvoice = (clone $query)->sum('possible_invoice');
$totalTopDown = (clone $query)->sum('top_down');

$totalAmountIdr = (clone $query)->sum('amount');
$totalAmountUsd = (clone $query)->sum('amount_usd');

    $total20Ton = SalesData::selectRaw(
        'SUM(CAST(top_down AS INTEGER)) as total'
    )->value('total');

    // By Region
    $summaryRegion = SalesData::selectRaw("
        by_region,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('by_region')
    ->orderBy('by_region')
    ->get();

    // By End Destination
    $summaryDestination = SalesData::selectRaw("
        end_dest,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('end_dest')
    ->orderBy('end_dest')
    ->get();

    // By Salesman
    $summarySalesman = SalesData::selectRaw("
        ppsr,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('ppsr')
    ->orderBy('ppsr')
    ->get();

    // By Sales Leader
    $summarySalesLeader = SalesData::selectRaw("
        sales_leader,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('sales_leader')
    ->orderBy('sales_leader')
    ->get();

    // By Branch Leader
    $summaryBranchLeader = SalesData::selectRaw("
        branch_head_leader,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('branch_head_leader')
    ->orderBy('branch_head_leader')
    ->get();

    // By Status
    $summaryStatus = SalesData::selectRaw("
        status,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('status')
    ->orderBy('status')
    ->get();

    // By Confidence
    $summaryConfidence = SalesData::selectRaw("
        confidence_level,
        SUM(COALESCE(possible_invoice::numeric,0)) as qty,
        SUM(COALESCE(top_down::numeric,0)) as qty20t,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('confidence_level')
    ->orderBy('confidence_level')
    ->get();

    return view('dashboard', compact(
        'data',
        'total',
        'count',
        'total20Ton',


        'totalPossibleInvoice',
        'totalTopDown',

        'totalAmountIdr',
        'totalAmountUsd',

        'summaryRegion',
        'summaryDestination',
        'summarySalesman',
        'summarySalesLeader',
        'summaryBranchLeader',
        'summaryStatus',
        'summaryConfidence'
    ));
    }

    public function import(Request $request)
    {
    $request->validate([
        'file' => 'required|mimes:xlsx,csv,xls'
    ]);

    if (!$request->file('file')->isValid()) {
        return back()->with('error', 'File tidak valid!');
    }

    Excel::import(new SalesImport, $request->file('file'));

    return redirect()->back()->with('success', 'Data berhasil diimport!');
    }

    public function store(Request $request)
    {
         $qty = $request->possible_invoice ?? 0;

    $amountIdr = $request->amount ?? 0;

    $hedgingRate = $request->hedging_rate ?? 0;

    $amountUsd = 0;

    if ($hedgingRate > 0) {
        $amountUsd = ($amountIdr * $qty) / $hedgingRate;
    }
        SalesData::create([
    'sales_leader' => $request->sales_leader,
    'area' => $request->area,
    'ppsr' => $request->ppsr,
    'end_dest' => $request->end_dest,
    'customer' => $request->customer,
    'pp_st' => $request->pp_st,
    'model' => $request->model,
    'possible_invoice' => $request->possible_invoice,
    'top_down' => $request->top_down,
    'amount' => $request->amount,
    'hedging_rate' => $hedgingRate,
    'amount_usd' => $amountUsd,
    'top' => $request->top,
    'status' => $request->status ?? 'pending',
    'serial_number' => $request->serial_number,
    'confidence_level' => $request->confidence_level,
    'target_invoice' => $request->target_invoice,
    'week' => $request->week,
    'gp_percent' => $request->gp_percent,
    'gp_value' => $request->gp_value,
    'np_percent' => $request->np_percent,
]);

        return redirect()->route('dashboard');
    }

    public function summary()
{
    $byRegion = SalesData::selectRaw("
            by_region,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('by_region')
        ->get();

    $byDestination = SalesData::selectRaw("
            end_dest,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('end_dest')
        ->get();

    $bySalesman = SalesData::selectRaw("
            ppsr,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('ppsr')
        ->get();

    $bySalesLeader = SalesData::selectRaw("
            sales_leader,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('sales_leader')
        ->get();

    $byBranchLeader = SalesData::selectRaw("
            branch_head_leader,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('branch_head_leader')
        ->get();

    $byStatus = SalesData::selectRaw("
            status,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('status')
        ->get();

    $byConfidence = SalesData::selectRaw("
            confidence_level,
            COUNT(*) as total_possible,
            SUM(COALESCE(top_down::numeric, 0)) as total_20t,
            SUM(COALESCE(amount, 0)) as total_amount
        ")
        ->groupBy('confidence_level')
        ->get();

    $summaryRegion = SalesData::selectRaw("
    by_region,
    SUM(CAST(possible_invoice AS numeric)) as qty,
    SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('by_region')
    ->get();

    $summarySalesman = SalesData::selectRaw("
        ppsr,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('ppsr')
    ->get();

    $summarySalesLeader = SalesData::selectRaw("
        sales_leader,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('sales_leader')
    ->get();

    $summaryBranchLeader = SalesData::selectRaw("
        branch_head_leader,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('branch_head_leader')
    ->get();

    $summaryStatus = SalesData::selectRaw("
        status,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('status')
    ->get();

    $summaryConfidence = SalesData::selectRaw("
        confidence_level,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('confidence_level')
    ->get();

    $summaryDestination = SalesData::selectRaw("
        end_dest,
        SUM(CAST(possible_invoice AS numeric)) as qty,
        SUM(COALESCE(amount,0)) as value
    ")
    ->groupBy('end_dest')
    ->get();

    return view('sales.summary', compact(
        'byRegion',
        'byDestination',
        'bySalesman',
        'bySalesLeader',
        'byBranchLeader',
        'byStatus',
        'byConfidence'
    ));
}

    public function show(SalesData $salesData)
    {
        //
    }

    public function edit($id)
{
    $data = SalesData::findOrFail($id);
    return view('sales.edit', compact('data'));
}

public function export()
{
    return Excel::download(new SalesDataExport, 'sales_data.xlsx');
}

   
   public function update(Request $request, $id)
{
    $data = SalesData::findOrFail($id);

    if (!$data) {
        dd("Data tidak ditemukan");
    }

    
    if ($request->has('row_color')) {
        $data->update([
            'row_color' => $request->row_color
        ]);

        return back();
    }

    $qty = $request->possible_invoice ?? 0;

    $amountIdr = $request->amount ?? 0;

    $hedgingRate = $request->hedging_rate ?? 0;

    $amountUsd = 0;

    if ($hedgingRate > 0) {
        $amountUsd = ($amountIdr * $qty) / $hedgingRate;
    }

    
    $data->update([
        'sales_leader' => $request->sales_leader,
        'area' => $request->area,
        'ppsr' => $request->ppsr,
        'end_dest' => $request->end_dest,
        'customer' => $request->customer,
        'pp_st' => $request->pp_st,
        'model' => $request->model,
        'possible_invoice' => $request->possible_invoice,
        'top_down' => $request->top_down,
        'amount' => $request->amount,
        'hedging_rate' => $hedgingRate,
        'amount_usd' => $amountUsd,
        'top' => $request->top,
        'status' => $request->status,
        'serial_number' => $request->serial_number,
        'confidence_level' => $request->confidence_level,
        'target_invoice' => $request->target_invoice,
        
        'gp_percent' => $request->gp_percent,
        'gp_value' => $request->gp_value,
        'np_percent' => $request->np_percent,
        'week' => $request->week,
        'branch_head_leader' => $request->branch_head_leader,
        'by_region' => $request->by_region,
    ]);

    return redirect()->route('dashboard')->with('success', 'Data berhasil diupdate');
}

    
    public function destroy($id)
{
    $data = SalesData::find($id);

    if (!$data) {
        return back()->with('error', 'Data tidak ditemukan');
    }

    $data->delete();

    return back()->with('success', 'Data berhasil dihapus');
}

    public function inlineUpdate(Request $request, $id)
{
    $sale = SalesData::findOrFail($id);

    $qty = $request->possible_invoice ?? 0;

    $amountIdr = $request->amount ?? 0;

    $hedgingRate = $request->hedging_rate ?? 0;

    $amountUsd = 0;

    if ($hedgingRate > 0) {
        $amountUsd = ($amountIdr * $qty) / $hedgingRate;
    }

    $sale->update([

        'sales_leader' => $request->sales_leader,
        'area' => $request->area,
        'ppsr' => $request->ppsr,
        'end_dest' => $request->end_dest,
        'customer' => $request->customer,
        'pp_st' => $request->pp_st,
        'model' => $request->model,
        'possible_invoice' => $request->possible_invoice,
        'top_down' => $request->top_down,
        'amount' => $request->amount,
        'hedging_rate' => $hedgingRate,
        'amount_usd' => $amountUsd,
        'top' => $request->top,
        'status' => $request->status,
        'serial_number' => $request->serial_number,
        'confidence_level' => $request->confidence_level,
        'target_invoice' => $request->target_invoice,
        
        'gp_percent' => $request->gp_percent,
        'gp_value' => $request->gp_value,
        'np_percent' => $request->np_percent,
        'week' => $request->week,
        'branch_head_leader' => $request->branch_head_leader,
        'by_region' => $request->by_region,

    ]);

    return response()->json([
    'success' => true,
    'data' => [
        'hedging_rate' => $sale->hedging_rate,
        'amount_usd' => $sale->amount_usd,
    ]
    ]);
}

}