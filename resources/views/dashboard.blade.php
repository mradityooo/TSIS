@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- TITLE -->
    <div class="border-l-4 border-yellow-400 pl-4">
        <h1 class="text-lg font-bold uppercase text-gray-900">
            Management Orchestrator
        </h1>
        <p class="text-xs text-gray-500 uppercase tracking-wider">
            Enterprise Monitoring & Data Portal
        </p>
    </div>

    <!-- ================= MODULE A ================= -->
    <div class="card">

        <button onclick="toggle('inputBox')"
            class="w-full flex justify-between items-center p-4 bg-gray-50 border-b">

            <div class="flex items-center gap-4">

    <!-- ICON -->
    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center border">

    <svg xmlns="http://www.w3.org/2000/svg"
        class="w-5 h-5 text-yellow-600"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor">

        <path stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 7c0-1.104 3.134-2 7-2s7 .896 7 2-3.134 2-7 2-7-.896-7-2zm0 5c0 1.104 3.134 2 7 2s7-.896 7-2m-14 5c0 1.104 3.134 2 7 2s7-.896 7-2"/>

    </svg>

</div>

    <!-- TEXT -->
    <div class="flex items-center h-10">
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800">
            Entity Registry
        </h3>
    </div>

</div>

            <span class="text-gray-400 text-xs">▼</span>
        </button>

        <div id="inputBox" class="hidden p-5 space-y-4">

    <!-- ACTION BAR -->
    <div class="flex items-center">

    <!-- KIRI -->
    <button onclick="openModal()"
        class="bg-yellow-400 hover:bg-yellow-500 text-black text-xs font-bold px-4 py-2">
        INPUT DATA
    </button>

    <!-- SPACER (INI KUNCINYA) -->
    <div class="flex-1"></div>

    <!-- KANAN -->

       <button
        type="button"
        onclick="toggle('filterBox')"
        class="bg-blue-500 hover:bg-blue-600 text-white  text-xs font-bold px-4 py-2">
        FILTER
    </button>

    <a href="{{ route('export') }}"
        class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-4 py-2">
        EXPORT EXCEL
    </a>

   <button onclick="openImportModal()"
    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold px-4 py-2">
    IMPORT EXCEL
</button>

</div>

<div id="filterBox" class="hidden mt-4 border p-4 bg-gray-50 rounded">

    <form method="GET" action="{{ route('dashboard') }}"
          class="flex gap-3 flex-wrap">

        <input type="text"
               name="sales_leader"
               placeholder="Sales Leader"
               class="border rounded px-3 py-1 text-sm">

        <input type="text"
               name="area"
               placeholder="Area"
               class="border rounded px-3 py-1 text-sm">

        <input type="text"
               name="status"
               placeholder="Status"
               class="border rounded px-3 py-1 text-sm">

        <button
            type="submit"
            class="h-8 px-4 bg-blue-600 text-blue rounded text-sm">
            Apply
        </button>

        <a href="{{ route('dashboard') }}"
        class="h-8 px-4 flex items-center bg-gray-500 text-white rounded text-sm">
        Reset
        </a>

    </form>

</div>


    <!-- TABLE -->
    <div class="relative border bg-white overflow-x-auto overflow-y-visible max-h-[75vh]">

<table class="min-w-[1500px] text-xs whitespace-nowrap border-collapse h-fit">

    <!-- HEADER -->
    <thead class="bg-yellow-300">
<tr>
    <th class="border px-2 py-1 text-center">Action</th>
    <th class="border px-2 py-1 text-center">No</th>
    <th class="border px-2 py-0">Sales Leader</th>
    <th class="border px-2 py-0">Area</th>
    <th class="border px-2 py-0">PPSR Name</th>
    <th class="border px-2 py-0">End Destination</th>
    <th class="border px-2 py-0">Customer Name</th>
    <th class="border px-2 py-0">PP/ST3/ST5</th>
    <th class="border px-2 py-0">Model</th>
    <th class="border px-2 py-0">Possible Invoice (All)</th>
    <th class="border px-2 py-0">Top Down 20 Ton</th>
    <th class="border px-2 py-0">Amount</th>
    <th class="border px-2 py-0">TOP</th>
    <th class="border px-2 py-0">Status</th>
    <th class="border px-2 py-0">Serial Number</th>
    <th class="border px-2 py-0">Update</th>
    <th class="border px-2 py-0">Confidence Level</th>
    <th class="border px-2 py-0">Target Invoice</th>
    
    <th class="border px-2 py-0">%GP</th>
    <th class="border px-2 py-0">Value GP</th>
    <th class="border px-2 py-0">%NP</th>
    <th class="border px-2 py-0">Week</th>
    <th class="border px-2 py-0">Branch Head Leader</th>
    <th class="border px-2 py-0">By Region</th>
</tr>
</thead>

    <tbody>
    @foreach($data as $index => $row)

@php
$rowColor = match($row->row_color) {
    'approved' => 'bg-green-200',
    'partial' => 'bg-yellow-200',
    default => ''
};
@endphp


@csrf
@method('PUT')

<tr data-id="{{ $row->id }}"
    class="{{ $rowColor }} hover:opacity-80 transition leading-none">


    <td class="border px-2 py-1 text-center relative">

        <button
            type="button"
            onclick="toggleMenu('{{ $row->id }}', event)"
            class="w-6 h-6 flex items-center justify-center hover:bg-gray-200 rounded"
        >

    </button>

    

    <div id="menu-{{ $row->id }}"
        class="hidden absolute left-6 top-6 w-36 bg-white border shadow-lg text-xs z-50 rounded">

        <!-- EDIT -->
        <button type="button"
            class="btn-edit block w-full text-left px-3 py-2 hover:bg-gray-100">
            Edit
        </button>

        <!-- SAVE -->
        <button type="button"
            class="btn-save hidden block w-full text-left px-3 py-2 text-green-600 hover:bg-green-50">
            Save
        </button>

        <!-- APPROVED -->
        <!-- APPROVED -->
<form action="/sales/{{ $row->id }}" method="POST">
    @csrf
    @method('PUT')

    <input
        type="hidden"
        name="row_color"
        value="approved">

    <button
        type="submit"
        class="block w-full text-left px-3 py-2 hover:bg-green-100">

        Approved

    </button>
</form>

<!-- PARTIAL -->
<form action="/sales/{{ $row->id }}" method="POST">
    @csrf
    @method('PUT')

    <input
        type="hidden"
        name="row_color"
        value="partial">

    <button
        type="submit"
        class="block w-full text-left px-3 py-2 hover:bg-yellow-100">

        Partial

    </button>
</form>

        <!-- DELETE -->
        <form action="/sales/{{ $row->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Yakin hapus?')"
                class="block w-full text-left px-3 py-2 text-red-600 hover:bg-red-50">
                Delete
            </button>
        </form>

    </div>

</td>
    <!-- NO -->
    <td class="border px-2 py-1 text-center">{{ $index + 1 }}</td>

    <td class="border px-2 py-0 whitespace-nowrap leading-none">

<span class="view-mode">
    {{ $row->sales_leader }}
</span>

<input type="text"
    name="sales_leader"
    value="{{ $row->sales_leader }}"
    class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>
    <td class="border px-2 py-0 whitespace-nowrap leading-none">

<span class="view-mode">
    {{ $row->area }}
</span>

<input type="text"
    name="area"
    value="{{ $row->area }}"
    class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>
    <td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->ppsr ?? '-' }}
    </span>

    <input type="text"
        name="ppsr"
        value="{{ $row->ppsr }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->end_dest ?? '-' }}
    </span>

    <input type="text"
        name="end_dest"
        value="{{ $row->end_dest }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->customer }}
    </span>

    <input type="text"
        name="customer"
        value="{{ $row->customer }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->pp_st ?? '-' }}
    </span>

    <input type="text"
        name="pp_st"
        value="{{ $row->pp_st }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->model ?? '-' }}
    </span>

    <input type="text"
        name="model"
        value="{{ $row->model }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->possible_invoice ?? '-' }}
    </span>

    <input type="text"
        name="possible_invoice"
        value="{{ $row->possible_invoice }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->top_down ?? '-' }}
    </span>

    <input type="text"
        name="top_down"
        value="{{ $row->top_down }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- AMOUNT -->
<td class="border px-2 py-1 font-semibold">

    <span class="view-mode">
       {{ number_format($row->amount ?? 0, 0, ',', '.') }}
    </span>

    <input type="number"
        name="amount"
        value="{{ $row->amount }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->top ?? '-' }}
    </span>

    <input type="text"
        name="top"
        value="{{ $row->top }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->status ?? '-' }}
    </span>

    <input type="text"
        name="status"
        value="{{ $row->status }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->serial_number ?? '-' }}
    </span>

    <input type="text"
        name="serial_number"
        value="{{ $row->serial_number }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- UPDATE -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->update ?? '-' }}
    </span>

    <input type="text"
        name="update"
        value="{{ $row->update }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- CONFIDENCE -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->confidence_level ?? '-' }}
    </span>

    <input type="text"
        name="confidence_level"
        value="{{ $row->confidence_level }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- TARGET -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->target_invoice ?? '-' }}
    </span>

    <input type="text"
        name="target_invoice"
        value="{{ $row->target_invoice }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- WEEK -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->week ?? '-' }}
    </span>

    <input type="text"
        name="week"
        value="{{ $row->week }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- GP % -->
@php
$gpColor = ($row->gp_percent ?? 0) > 20
    ? 'text-green-600 font-bold'
    : 'text-red-500';
@endphp

<td class="border px-2 py-1 {{ $gpColor }}">

    <span class="view-mode">
        {{ $row->gp_percent ?? '-' }}
    </span>

    <input type="number"
        step="0.01"
        name="gp_percent"
        value="{{ $row->gp_percent }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- VALUE GP -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ isset($row->gp_value) ? number_format($row->gp_value) : '-' }}
    </span>

    <input type="number"
        name="gp_value"
        value="{{ $row->gp_value }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- NP % -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->np_percent ?? '-' }}
    </span>

    <input type="number"
        step="0.01"
        name="np_percent"
        value="{{ $row->np_percent }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- BRANCH HEAD LEADER -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->branch_head_leader ?? '-' }}
    </span>

    <input type="text"
        name="branch_head_leader"
        value="{{ $row->branch_head_leader }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- BY REGION -->
<td class="border px-2 py-0 whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->by_region ?? '-' }}
    </span>

    <input type="text"
        name="by_region"
        value="{{ $row->by_region }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

</tr>

</form>

@endforeach
    </tbody>

</table>
</div>

    <!-- FORM (HIDDEN) -->
    <div id="formBox" class="hidden border p-4">

        <h3 class="text-xs font-bold uppercase mb-3">
            Input Data
        </h3>

        <form method="POST" action="/sales">
@csrf

<div class="grid grid-cols-4 gap-3 text-xs">

    <input name="sales_leader" placeholder="Sales Leader" class="input">
    <input name="area" placeholder="Area" class="input">
    <input name="ppsr" placeholder="PPSR Name" class="input">
    <input name="end_dest" placeholder="End Destination" class="input">

    <input name="customer" placeholder="Customer" class="input">
    <input name="pp_st" placeholder="PP/ST" class="input">
    <input name="model" placeholder="Model" class="input">
    <input name="possible_invoice" placeholder="Possible Invoice" class="input">

    <input name="top_down" placeholder="Top Down" class="input">
    <input name="amount" placeholder="Amount" class="input">
    <input name="top" placeholder="TOP" class="input">

    <select name="status" class="input">
        <option>INVOICE</option>
        <option>OPEN</option>
    </select>

    <input name="serial_number" placeholder="Serial Number" class="input">
    <input name="update" placeholder="Update" class="input">

    <select name="confidence_level" class="input">
        <option>100%</option>
        <option>80%</option>
        <option>60%</option>
    </select>

    <input name="target_invoice" placeholder="Target Invoice" class="input">
    

    <input name="gp_percent" placeholder="GP (%)" class="input" type="number" step="0.01">
    <input name="gp_value" placeholder="Value GP" class="input" type="number">

    <input name="np_percent" placeholder="NP (%)" class="input" type="number" step="0.01">
    <input name="week" placeholder="Week" class="input">

    <input name="branch_head_leader" placeholder="Branch Head Leader" class="input">

    <input name="by_region" placeholder="By Region" class="input">

    </div>

<button class="btn-primary mt-3">
    SUBMIT DATA
</button>

</form>

    </div>

    <div id="importModal"
class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white w-[400px] max-w-[90%] shadow-lg">

        <!-- HEADER -->
        <div class="flex justify-between items-center px-5 py-3 border-b">
            <h2 class="text-sm font-semibold uppercase">
                Import Excel
            </h2>

            <button onclick="closeImportModal()" class="text-gray-400 text-lg">✕</button>
        </div>

        <!-- BODY -->
        <div class="p-5">

            <form action="{{ route('import.excel') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file" name="file"
                    class="w-full text-xs border p-2 mb-4"
                    required>

                <button
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white text-sm font-bold py-2">
                    IMPORT
                </button>
            </form>

        </div>

    </div>
</div>

</div>

    </div>

    <!-- ================= MODULE B ================= -->
    <div class="card">

    <!-- HEADER -->
    <button onclick="toggle('summaryBox')"
        class="w-full flex justify-between items-center p-4 bg-gray-50 border-b">

        <div class="flex items-center gap-4">

            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center border">

    <svg xmlns="http://www.w3.org/2000/svg"
        class="w-5 h-5 text-blue-600"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor">

        <path stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 17l6-6 4 4 8-8"/>

        <path stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M14 7h7v7"/>

    </svg>

</div>

            <div class="flex items-center h-10">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800">
                    Summary
                </h3>
            </div>

        </div>

        <span class="text-gray-400 text-xs">▼</span>
    </button>

    <!-- CONTENT -->
    <div id="summaryBox" class="hidden p-5 space-y-6">

        <!-- KPI -->
        <div class="grid grid-cols-3 gap-4 text-sm">

            <div class="border p-4">
                <p class="text-xs text-gray-500 uppercase">Total Amount</p>
                <h2 class="font-bold text-lg">
                    {{ number_format(\App\Models\SalesData::sum('amount')) }}
                </h2>
            </div>

            <div class="border p-4">
                <p class="text-xs text-gray-500 uppercase">Total All Model</p>
                <h2 class="font-bold text-lg">
                    {{ \App\Models\SalesData::count() }}
                </h2>
            </div>

          <div  class="border p-4">
            <p class="text-xs text-gray-500 uppercase">Total 20 Ton</p>
            <h2 class="font-bold text-lg">
                {{ number_format($total20Ton,0,',','.') }}
            </h2>
        </div>

        </div>

<div class="overflow-x-auto">
    <div class="flex gap-4 min-w-max" style="align-items:flex-start;">

        {{-- REGION --}}
        <table class="border border-collapse text-xs self-start h-fit">
        <thead class="bg-yellow-300">
        <tr>
            <th class="border px-2 py-1">By Salesman</th>
            <th class="border px-2 py-1">Qty</th>
            <th class="border px-2 py-1">Value</th>
        </tr>
        </thead>

            <tbody>
                @foreach($summaryRegion as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->by_region }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- END DESTINATION --}}
        <table class="border border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border px-2 py-1">End Destination by Branch</th>
                    <th class="border px-2 py-1">Qty</th>
                    <th class="border px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryDestination as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->end_dest }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SALESMAN --}}
        <table class="border border-collapse text-xs self-start h-fit">
    <thead class="bg-yellow-300">
        <tr>
            <th class="border px-2 py-1">By Salesman</th>
            <th class="border px-2 py-1">Qty</th>
            <th class="border px-2 py-1">Qty 20T</th>
            <th class="border px-2 py-1">Value</th>
        </tr>
    </thead>

    <tbody>
    @foreach($summarySalesman as $row)
        <tr>
            <td class="border px-2 py-1.5 whitespace-nowrap">
                {{ $row->ppsr }}
            </td>

            <td class="border px-2 py-1.5 whitespace-nowrap">
                {{ $row->qty }}
            </td>

            <td class="border px-2 py-1.5 whitespace-nowrap">
                {{ $row->qty20t }}
            </td>

            <td class="border px-2 py-1.5 whitespace-nowrap">
                {{ number_format($row->value,0,',','.') }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

        {{-- SALES LEADER --}}
        <table class="border border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border px-2 py-1">By Sales Leader</th>
                    <th class="border px-2 py-1">Qty</th>
                    <th class="border px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summarySalesLeader as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->sales_leader }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- BRANCH LEADER --}}
        <table class="border border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border px-2 py-1">By Branch Leader</th>
                    <th class="border px-2 py-1">Qty</th>
                    <th class="border px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryBranchLeader as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->branch_head_leader }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- STATUS --}}
        <table class="border border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border px-2 py-1">By Status</th>
                    <th class="border px-2 py-1">Qty</th>
                    <th class="border px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryStatus as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->status }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- CONFIDENCE --}}
        <table class="border border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border px-2 py-1">By Confidence Level</th>
                    <th class="border px-2 py-1">Qty</th>
                    <th class="border px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryConfidence as $row)
                <tr>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->confidence_level }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border px-2 py-1.5 whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

    </div>

</div>


<script>
document.addEventListener("DOMContentLoaded", function () {


    const ctx = document.getElementById('salesChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Amount',
                    data: data,
                }]
            }
        });
    }
});
</script>

</div>

<div id="modalForm"
class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

<div id="editModal"
class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white w-[600px] max-w-[90%] max-h-[85vh] overflow-y-auto shadow-lg">

        <!-- HEADER -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="text-sm font-semibold uppercase text-gray-800">
                Edit Data
            </h2>

            <button onclick="closeEditModal()" class="text-gray-400 text-lg">✕</button>
        </div>

        <!-- BODY -->
        <div class="px-6 py-5">

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4 text-sm">

                    <input name="sales_leader" id="edit_sales_leader" class="input">
                    <input name="area" id="edit_area" class="input">

                    <input name="ppsr" id="edit_ppsr" class="input">
                    <input name="end_dest" id="edit_end_dest" class="input">

                    <input name="customer" id="edit_customer" class="input">
                    <input name="model" id="edit_model" class="input">

                    <input name="amount" id="edit_amount" class="input">

                   

                    <input name="gp_percent" id="edit_gp_percent" class="input">

                    <input name="gp_value" id="edit_gp_value" class="input">

                    <input name="np_percent" id="edit_np_percent" class="input">

                     <input name="week" id="edit_week" class="input">

                    <input name="branch_head_leader"
                        id="edit_branch_head_leader"
                        class="input">

                    <input name="by_region"
                        id="edit_by_region"
                        class="input">

                </div>

                <div class="mt-6 flex justify-end gap-2">

                    <button type="button"
                        onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200">
                        Cancel
                    </button>

                    <button class="bg-yellow-400 px-5 py-2 font-semibold">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

    <!-- CONTAINER -->
    <div class="bg-white w-[600px] max-w-[90%] max-h-[85vh] overflow-y-auto rounded-none shadow-lg">

        <!-- HEADER -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="text-sm font-semibold uppercase text-gray-800 tracking-wide">
                Input Data
            </h2>

            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-700 text-lg">
                ✕
            </button>
        </div>

        <!-- BODY -->
        <div class="px-6 py-5">

            <form method="POST" action="/sales">
            @csrf

            <!-- GRID -->
            <div class="grid grid-cols-2 gap-4 text-sm">

                <input name="sales_leader" placeholder="Sales Leader" class="input">
                <input name="area" placeholder="Area" class="input">

                <input name="ppsr" placeholder="PPSR Name" class="input">
                <input name="end_dest" placeholder="End Destination" class="input">

                <input name="customer" placeholder="Customer" class="input">
                <input name="pp_st" placeholder="PP/ST" class="input">

                <input name="model" placeholder="Model" class="input">
                <input name="possible_invoice" placeholder="Possible Invoice" class="input">

                <input name="top_down" placeholder="Top Down" class="input">
                <input name="amount" placeholder="Amount" class="input">

                <input name="top" placeholder="TOP" class="input">

                <select name="status" class="input">
                    <option>INVOICE</option>
                    <option>OPEN</option>
                </select>

                <input name="serial_number" placeholder="Serial Number" class="input">
                <input name="update" placeholder="Update" class="input">

                <select name="confidence_level" class="input">
                    <option>100%</option>
                    <option>80%</option>
                    <option>60%</option>
                </select>

                <input name="target_invoice" placeholder="Target Invoice" class="input">

               

                <input name="gp_percent" placeholder="GP (%)" class="input" type="number" step="0.01">

                <input name="gp_value" placeholder="Value GP" class="input" type="number">

                <input name="np_percent" placeholder="NP (%)" class="input" type="number" step="0.01">

                 <input name="week" placeholder="Week" class="input">

            </div>

            <!-- FOOTER BUTTON -->
            <div class="mt-6 flex justify-end gap-2">

                <button type="button"
                    onclick="closeModal()"
                    class="px-4 py-2 text-sm bg-gray-200 rounded hover:bg-gray-300">
                    Cancel
                </button>

                <button class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm font-semibold px-5 py-2 rounded">
                    Submit
                </button>

            </div>

            </form>

        </div>

    </div>

</div>

<script>
function openModal() {
    let modal = document.getElementById('modalForm');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    let modal = document.getElementById('modalForm');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggle(id) {
    document.getElementById(id).classList.toggle('hidden');
}



function toggleMenu(id, event) {
    event.stopPropagation(); // 🔥 ini kunci utama!

    let menu = document.getElementById('menu-' + id);

    document.querySelectorAll('[id^="menu-"]').forEach(el => {
        if (el !== menu) el.classList.add('hidden');
    });

    menu.classList.toggle('hidden');
}
</script>

<script>
function openEditModal(id, data) {
    const form = document.getElementById('editForm');

    // set action
    form.action = '/sales/' + id;

    // isi data
    document.getElementById('edit_sales_leader').value = data.sales_leader ?? '';
    document.getElementById('edit_area').value = data.area ?? '';
    document.getElementById('edit_ppsr').value = data.ppsr ?? '';
    document.getElementById('edit_end_dest').value = data.end_dest ?? '';
    document.getElementById('edit_customer').value = data.customer ?? '';
    document.getElementById('edit_model').value = data.model ?? '';
    document.getElementById('edit_amount').value = data.amount ?? '';

document.getElementById('edit_gp_percent').value =
    data.gp_percent ?? '';

document.getElementById('edit_gp_value').value =
    data.gp_value ?? '';

document.getElementById('edit_np_percent').value =
    data.np_percent ?? '';

document.getElementById('edit_week').value =
    data.week ?? '';


document.getElementById('edit_branch_head_leader').value =
    data.branch_head_leader ?? '';

document.getElementById('edit_by_region').value =
    data.by_region ?? '';

    // tampilkan modal
    let modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal() {
    let modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<script>
function changeStatus(id, status) {
    fetch('/sales/' + id, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: status })
    })
    .then(() => location.reload());
}
</script>

<script>
function openImportModal() {
    let modal = document.getElementById('importModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeImportModal() {
    let modal = document.getElementById('importModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<script>

document.querySelectorAll('.btn-edit').forEach(button => {

    button.addEventListener('click', function () {

        let row = this.closest('tr');

        // hide text
        row.querySelectorAll('.view-mode').forEach(el => {
            el.classList.add('hidden');
        });

        // show input
        row.querySelectorAll('.edit-mode').forEach(el => {
            el.classList.remove('hidden');
        });

        // toggle button
        row.querySelector('.btn-save').classList.remove('hidden');

        this.classList.add('hidden');

    });

});

document.querySelectorAll('.btn-save').forEach(button => {

    button.addEventListener('click', async function () {

        let row = this.closest('tr');

        let id = row.dataset.id;

        let formData = {

            sales_leader:
                row.querySelector('[name="sales_leader"]')?.value,

            area:
                row.querySelector('[name="area"]')?.value,

            ppsr:
                row.querySelector('[name="ppsr"]')?.value,

            end_dest:
                row.querySelector('[name="end_dest"]')?.value,

            customer:
                row.querySelector('[name="customer"]')?.value,

            pp_st:
                row.querySelector('[name="pp_st"]')?.value,

            model:
                row.querySelector('[name="model"]')?.value,

            possible_invoice:
                row.querySelector('[name="possible_invoice"]')?.value,

            top_down:
                row.querySelector('[name="top_down"]')?.value,

            amount:
                row.querySelector('[name="amount"]')?.value,

            top:
                row.querySelector('[name="top"]')?.value,

            status:
                row.querySelector('[name="status"]')?.value,

            serial_number:
                row.querySelector('[name="serial_number"]')?.value,

            update:
                row.querySelector('[name="update"]')?.value,

            confidence_level:
                row.querySelector('[name="confidence_level"]')?.value,

            target_invoice:
                row.querySelector('[name="target_invoice"]')?.value,

            gp_percent:
                row.querySelector('[name="gp_percent"]')?.value,

            gp_value:
                row.querySelector('[name="gp_value"]')?.value,

            np_percent:
                row.querySelector('[name="np_percent"]')?.value,

            week:
                row.querySelector('[name="week"]')?.value,

            branch_head_leader:
                row.querySelector('[name="branch_head_leader"]')?.value,

            by_region:
                row.querySelector('[name="by_region"]')?.value,

        };

        let response = await fetch(`/sales/${id}/inline-update`, {

            method: 'PUT',

            headers: {
                'Content-Type': 'application/json',

                'X-CSRF-TOKEN':
                    document.querySelector('meta[name="csrf-token"]').content
            },

            body: JSON.stringify(formData)

        });

        let result = await response.json();

        if(result.success){

            // update tampilan text
            row.querySelectorAll('.view-mode').forEach(span => {

                let input = span.parentElement.querySelector('.edit-mode');

                if(input){

                    span.textContent = input.value;

                }

                span.classList.remove('hidden');

            });

            // sembunyikan input
            row.querySelectorAll('.edit-mode').forEach(input => {
                input.classList.add('hidden');
            });

            // toggle button
            row.querySelector('.btn-edit').classList.remove('hidden');

            row.querySelector('.btn-save').classList.add('hidden');

        } else {

            alert('Update gagal');

        }

    });

});

</script>

@endsection