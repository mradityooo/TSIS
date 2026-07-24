@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- TITLE -->
    <div class="border border-black-l-4 border-yellow-400 pl-4">
        <h1 class="text-lg font-bold uppercase text-gray-900">
            Possible Invoice System Input & Summary
        </h1>
        <p class="text-xs text-gray-500 uppercase tracking-wider">
            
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
<div class="flex items-center gap-2">

    <!-- KIRI: normal mode -->
    <div id="normalActions" class="flex items-center gap-2">
        <button onclick="openModal()"
            class="bg-yellow-400 hover:bg-yellow-500 text-black text-xs font-bold px-4 py-2">
            Input Data
        </button>
    </div>

    <!-- KIRI: select mode (hidden by default) -->
    <div id="selectActions" class="hidden flex items-center gap-2">
        <button onclick="bulkDelete()"
            class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-4 py-2">
            Delete (<span id="selectedCount">0</span>)
        </button>
        <button onclick="bulkApproved()"
            class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-4 py-2">
                Invoice
        </button>
        <button onclick="bulkPartial()"
            class="bg-yellow-400 hover:bg-yellow-500 text-black text-xs font-bold px-4 py-2">
            Progress RA/BAST
        </button>
        <button onclick="bulkResetColor()"
            class="bg-gray-500 hover:bg-gray-600 text-white text-xs font-bold px-4 py-2">
            Default
        </button>
        <button id="btnEdit" onclick="editSelected()"
            class="bg-gray-400 text-white text-xs font-bold px-4 py-2 cursor-not-allowed"
            disabled>
            Edit
        </button>
    </div>

    <!-- SPACER -->
    <div class="flex-1"></div>

    <!-- KANAN -->
    <div id="normalRight" class="flex items-center gap-2">
        <button type="button" onclick="toggle('filterBox')"
            class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold px-4 py-2">
            Filter
        </button>
        <a href="{{ route('export') }}"
            class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-4 py-2">
            Export Excel
        </a>
        <button onclick="openImportModal()"
            class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold px-4 py-2">
            Import Excel
        </button>
    </div>

   <!-- SELECT / CANCEL button (selalu tampil di kanan) -->
    <button id="btnSelect" onclick="toggleSelectMode()"
        class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold px-4 py-2">
        Select
    </button>

</div>

<div id="filterBox" class="hidden mt-4 border p-4 bg-gray-50 rounded">

    <form method="GET" action="{{ route('dashboard') }}"
          class="flex gap-3 flex-wrap">

        <input type="text"
               name="sales_leader"
               placeholder="Sales Leader"
               class="border border-black px-3 py-2 text-sm basis-[140px] max-w-[140px] flex-none">

        <input type="text"
               name="area"
               placeholder="Area"
               class="border border-black px-3 py-2 text-sm basis-[120px] max-w-[120px] flex-none">

        <input type="text"
               name="status"
               placeholder="Status"
               class="border border-black px-3 py-2 text-sm basis-[120px] max-w-[120px] flex-none">

               <select
                    name="confidence_level"
                   class="border border-black px-3 py-2 text-sm basis-[170px] max-w-[170px] flex-none bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">Confidence Level</option>

                    <option value="100"
                        {{ request('confidence_level') == '100' ? 'selected' : '' }}>
                        100%
                    </option>

                    <option value="not100"
                        {{ request('confidence_level') == 'not100' ? 'selected' : '' }}>
                        Belum 100%
                    </option>

                </select>

        <button
    type="submit"
    class="border border-black border-blue-500 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold w-24 py-2">
    Apply
</button>

<a
    href="{{ route('dashboard') }}"
    class="border border-black border-gray-500 bg-gray-500 hover:bg-gray-600 text-white text-sm font-semibold w-24 py-2 flex items-center justify-center">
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
    <th id="thCheckbox" rowspan="2" class="border border-black px-2 py-1 text-center hidden">
        <input type="checkbox" id="selectAll">
    </th>

    <th rowspan="2" class="border border-black px-2 py-1">No</th>
    <th rowspan="2" class="border border-black px-2 py-1">Sales Leader</th>
    <th rowspan="2" class="border border-black px-2 py-1">Area</th>
    <th rowspan="2" class="border border-black px-2 py-1">PPSR Name</th>
    <th rowspan="2" class="border border-black px-2 py-1">End Destination</th>
    <th rowspan="2" class="border border-black px-2 py-1">Customer Name</th>
    <th rowspan="2" class="border border-black px-2 py-1">PP/ST3/ST5</th>
    <th rowspan="2" class="border border-black px-2 py-1">Model</th>

    <th class="border border-black text-center">
        {{ $totalPossibleInvoice }}
    </th>

    <th class="border border-black text-center">
        {{ $totalTopDown }}
    </th>

    <th class="border border-black text-center">
    {{ number_format($totalAmountIdr, 0, ',', '.') }}
    </th>

    <th rowspan="2" class="border border-black px-2 py-1">Hedging Rate</th>

    <th class="border border-black text-center">
    {{ number_format($totalAmountUsd, 2) }}
    </th>
    <th rowspan="2" class="border border-black px-2 py-1">TOP</th>
    <th rowspan="2" class="border border-black px-2 py-1">Status</th>
    <th rowspan="2" class="border border-black px-2 py-1">Serial Number</th>
    <th rowspan="2" class="border border-black px-2 py-1">Update</th>
    <th rowspan="2" class="border border-black px-2 py-1">Confidence Level</th>
    <th rowspan="2" class="border border-black px-2 py-1">Target Invoice</th>
    <th rowspan="2" class="border border-black px-2 py-1">GP %</th>
    <th rowspan="2" class="border border-black px-2 py-1">Value GP</th>
    <th rowspan="2" class="border border-black px-2 py-1">NPV</th>
    <th rowspan="2" class="border border-black px-2 py-1">Week</th>
    <th rowspan="2" class="border border-black px-2 py-1">Branch Head Leader</th>
    <th rowspan="2" class="border border-black px-2 py-1">By Region</th>
</tr>

<tr>
    <th class="border border-black px-4 py-1 min-w-[140px]">Possible Invoice (All)</th>
    <th class="border border-black px-4 py-1 min-w-[140px]">Top Down 20 Ton</th>
    <th class="border border-black px-4 py-1 min-w-[140px]">Amount IDR</th>
    <th class="border border-black px-4 py-1 min-w-[140px]">Amount USD</th>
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


<tr data-id="{{ $row->id }}"
    class="{{ $rowColor }} hover:opacity-80 transition leading-none">

    <td class="td-checkbox border px-2 py-1 text-center hidden">
        <input type="checkbox" class="row-checkbox cursor-pointer" value="{{ $row->id }}">
    </td>

    <!-- NO -->
    <td class="border border-black px-2 py-1 text-center">{{ $index + 1 }}</td>

        <!--  -->

    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

<span class="view-mode">
    {{ $row->sales_leader }}
</span>

<input type="text"
    name="sales_leader"
    value="{{ $row->sales_leader }}"
    class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>
    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

<span class="view-mode">
    {{ $row->area }}
</span>

<input type="text"
    name="area"
    value="{{ $row->area }}"
    class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>
    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->ppsr ?? '-' }}
    </span>

    <input type="text"
        name="ppsr"
        value="{{ $row->ppsr }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->end_dest ?? '-' }}
    </span>

    <input type="text"
        name="end_dest"
        value="{{ $row->end_dest }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->customer }}
    </span>

    <input type="text"
        name="customer"
        value="{{ $row->customer }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->pp_st ?? '-' }}
    </span>

    <input type="text"
        name="pp_st"
        value="{{ $row->pp_st }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->model ?? '-' }}
    </span>

    <input type="text"
        name="model"
        value="{{ $row->model }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->possible_invoice ?? '-' }}
    </span>

    <input type="text"
        name="possible_invoice"
        value="{{ $row->possible_invoice }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->top_down ?? '-' }}
    </span>

    <input type="text"
        name="top_down"
        value="{{ $row->top_down }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- AMOUNT -->
<td class="border border-black px-2 py-1 font-semibold text-center">

    <span class="view-mode amount-idr">
       {{ number_format($row->amount ?? 0, 0, ',', '.') }}
    </span>

    <input type="number"
        name="amount"
        value="{{ $row->amount }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-1 text-center">

    <span class="view-mode hedging-rate">
    {{ $row->hedging_rate !== null ? number_format($row->hedging_rate, 0, ',', '.') : '-' }}
    </span>

    <input
        type="number"
        step="0.01"
        name="hedging_rate"
        value="{{ $row->hedging_rate }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-1 text-center">

    <span class="view-mode amount-usd">
        {{ $row->amount_usd !== null ? number_format($row->amount_usd,2) : '-' }}
    </span>

    <span class="edit-mode hidden">
        {{ $row->amount_usd !== null ? number_format($row->amount_usd,2) : '-' }}
    </span>

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->top ?? '-' }}
    </span>

    <input type="text"
        name="top"
        value="{{ $row->top }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->status ?? '-' }}
    </span>

    <input type="text"
        name="status"
        value="{{ $row->status }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->serial_number ?? '-' }}
    </span>

    <input type="text"
        name="serial_number"
        value="{{ $row->serial_number }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- UPDATE -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->update ?? '-' }}
    </span>

    <input type="text"
        name="update"
        value="{{ $row->update }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- CONFIDENCE -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
    @php
        $confidence = $row->confidence_level;
    @endphp

    @if(is_numeric($confidence))
        {{ number_format((float)$confidence * 100, 0) }}%
    @elseif(!empty($confidence))
        {{ $confidence }}
    @else
        -
    @endif
</span>

    <input type="text"
        name="confidence_level"
        value="{{ $row->confidence_level }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- TARGET -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->target_invoice ?? '-' }}
    </span>

    <input type="text"
        name="target_invoice"
        value="{{ $row->target_invoice }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- GP % -->
@php
$gpColor = ($row->gp_percent ?? 0) > 20
    ? 'text-green-600 font-bold'
    : 'text-red-500';
@endphp

<td class="border border-black px-2 py-1 {{ $gpColor }} text-center">

    <span class="view-mode">
    @if(empty($row->gp_percent) || $row->gp_percent == 0)
        -
    @else
        {{ number_format(abs($row->gp_percent) * 100, 2, ',', '.') }}%
    @endif
</span>

    <input type="number"
        step="0.01"
        name="gp_percent"
        value="{{ $row->gp_percent }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- VALUE GP -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
    @if(empty($row->gp_value) || $row->gp_value == 0)
        -
    @else
        {{ number_format(abs($row->gp_value), 0, ',', '.') }}
    @endif
    </span>

    <input type="number"
        name="gp_value"
        value="{{ $row->gp_value }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- NP % -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->np_percent ?? '-' }}
    </span>

    <input type="number"
        step="0.01"
        name="np_percent"
        value="{{ $row->np_percent }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- WEEK -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none text-center">

    <span class="view-mode">
        {{ $row->week ?? '-' }}
    </span>

    <input type="text"
        name="week"
        value="{{ $row->week }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- BRANCH HEAD LEADER -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->branch_head_leader ?? '-' }}
    </span>

    <input type="text"
        name="branch_head_leader"
        value="{{ $row->branch_head_leader }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

<!-- BY REGION -->
<td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap leading-none">

    <span class="view-mode">
        {{ $row->by_region ?? '-' }}
    </span>

    <input type="text"
        name="by_region"
        value="{{ $row->by_region }}"
        class="edit-mode hidden border px-2 py-0 w-full text-xs">

</td>

</tr>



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
    <input name="amount" placeholder="Amount IDR" class="input" type="number">
    <input name="hedging_rate" placeholder="Hedging Rate" class="input" type="number" step="0.01">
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

            <div class="border border-black p-4">
                <p class="text-xs text-gray-500 uppercase">Total Amount</p>
                <h2 class="font-bold text-lg">
                    {{ number_format(\App\Models\SalesData::sum('amount')) }}
                </h2>
            </div>

            <div class="border border-black p-4">
                <p class="text-xs text-gray-500 uppercase">Total All Model</p>
                <h2 class="font-bold text-lg">
                    {{ \App\Models\SalesData::count() }}
                </h2>
            </div>

          <div  class="border border-black p-4">
            <p class="text-xs text-gray-500 uppercase">Total 20 Ton</p>
            <h2 class="font-bold text-lg">
                {{ number_format($total20Ton,0,',','.') }}
            </h2>
        </div>

        </div>

<div class="overflow-x-auto">
    <div class="flex gap-4 min-w-max" style="align-items:flex-start;">

        {{-- REGION --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
        <thead class="bg-yellow-300">
        <tr>
            <th class="border border-black px-2 py-1">By Region</th>
            <th class="border border-black px-2 py-1">Qty</th>
            <th class="border border-black px-2 py-1">Value</th>
        </tr>
        </thead>

            <tbody>
                @foreach($summaryRegion as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->by_region }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- END DESTINATION --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border border-black px-2 py-1">End Destination by Branch</th>
                    <th class="border border-black px-2 py-1">Qty</th>
                    <th class="border border-black px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryDestination as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->end_dest }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SALESMAN --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
    <thead class="bg-yellow-300">
        <tr>
            <th class="border border-black px-2 py-1">By Salesman</th>
            <th class="border border-black px-2 py-1">Qty</th>
            <th class="border border-black px-2 py-1">Qty 20T</th>
            <th class="border border-black px-2 py-1">Value</th>
        </tr>
    </thead>

    <tbody>
    @foreach($summarySalesman as $row)
        <tr>
            <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                {{ $row->ppsr }}
            </td>

            <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                {{ $row->qty }}
            </td>

            <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                {{ $row->qty20t }}
            </td>

            <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                {{ number_format($row->value,0,',','.') }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

        {{-- SALES LEADER --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border border-black px-2 py-1">By Sales Leader</th>
                    <th class="border border-black px-2 py-1">Qty</th>
                    <th class="border border-black px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summarySalesLeader as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->sales_leader }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- BRANCH LEADER --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border border-black px-2 py-1">By Branch Leader</th>
                    <th class="border border-black px-2 py-1">Qty</th>
                    <th class="border border-black px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryBranchLeader as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->branch_head_leader }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- STATUS --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border border-black px-2 py-1">By Status</th>
                    <th class="border border-black px-2 py-1">Qty</th>
                    <th class="border border-black px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryStatus as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->status }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
                        {{ number_format($row->value,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- CONFIDENCE --}}
        <table class="border border-black border-collapse text-xs self-start h-fit">
            <thead class="bg-yellow-300">
                <tr>
                    <th class="border border-black px-2 py-1">By Confidence Level</th>
                    <th class="border border-black px-2 py-1">Qty</th>
                    <th class="border border-black px-2 py-1">Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($summaryConfidence as $row)
                <tr>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->confidence_level }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">{{ $row->qty }}</td>
                    <td class="border border-black px-2 py-0 h-[26px] whitespace-nowrap">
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
                <input name="amount" placeholder="Amount IDR" class="input">

                <input name="hedging_rate" placeholder="Hedging Rate" class="input" type="number" step="0.01">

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
function changeStatus(id, status) {
    fetch('/sales/' + id, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: status })
    })
    .then(() => {
    checkedRows.forEach(row => {
        row.classList.remove(
            'bg-red-100',
            'bg-yellow-100'
        );

        row.classList.add('bg-green-100');
    });
})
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
let selectMode = false;

function toggleSelectMode() {
    selectMode = !selectMode;
    const btn = document.getElementById('btnSelect');
    const normalActions = document.getElementById('normalActions');
    const selectActions = document.getElementById('selectActions');
    const normalRight = document.getElementById('normalRight');
    const thCheckbox = document.getElementById('thCheckbox');
    const tdCheckboxes = document.querySelectorAll('.td-checkbox');

    if (selectMode) {
        // masuk select mode
        btn.textContent = 'CANCEL';
        btn.classList.replace('bg-blue-500', 'bg-gray-500');
        btn.classList.replace('hover:bg-blue-600', 'hover:bg-gray-600');
        normalActions.classList.add('hidden');
        selectActions.classList.remove('hidden');
        normalRight.classList.add('hidden');
        thCheckbox.classList.remove('hidden');
        tdCheckboxes.forEach(td => td.classList.remove('hidden'));
    } else {
        // keluar select mode
        btn.textContent = 'SELECT';
        btn.classList.replace('bg-gray-500', 'bg-blue-500');
        btn.classList.replace('hover:bg-gray-600', 'hover:bg-blue-600');
        normalActions.classList.remove('hidden');
        selectActions.classList.add('hidden');
        normalRight.classList.remove('hidden');
        thCheckbox.classList.add('hidden');
        tdCheckboxes.forEach(td => td.classList.add('hidden'));

        // reset semua checkbox
        document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
        updateActionButtons();
    }
}

// SELECT ALL
document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
    updateActionButtons();
});

document.querySelectorAll('.row-checkbox').forEach(cb => {
    cb.addEventListener('change', updateActionButtons);
});

function updateActionButtons() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const count = checked.length;
    document.getElementById('selectedCount').textContent = count;

    // tombol edit: aktif hanya kalau pilih tepat 1
    const btnEdit = document.getElementById('btnEdit');
    if (count === 1) {
        btnEdit.disabled = false;
        btnEdit.classList.remove('bg-gray-400', 'cursor-not-allowed');
        btnEdit.classList.add('bg-blue-500', 'hover:bg-blue-600', 'cursor-pointer');
    } else {
        btnEdit.disabled = true;
        btnEdit.classList.add('bg-gray-400', 'cursor-not-allowed');
        btnEdit.classList.remove('bg-blue-500', 'hover:bg-blue-600', 'cursor-pointer');
    }
}

// BULK DELETE
async function bulkDelete() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checked).map(cb => cb.value);
    if (ids.length === 0) return;
    if (!confirm(`Yakin hapus ${ids.length} data?`)) return;

    const response = await fetch('/sales/bulk-delete', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ ids })
    });

    const result = await response.json();
    if (result.success) {
        checked.forEach(cb => cb.closest('tr').remove());
        document.getElementById('selectAll').checked = false;
        updateActionButtons();
    } else {
        alert('Gagal hapus data');
    }
}

// BULK APPROVED
async function bulkApproved() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checked).map(cb => cb.value);
    if (ids.length === 0) return;


    const response = await fetch('/sales/bulk-color', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ ids, row_color: 'approved' })
    });

    const result = await response.json();
    if (result.success) {
        checked.forEach(cb => {
            const row = cb.closest('tr');
            row.classList.remove('bg-green-200', 'bg-yellow-200');
            row.classList.add('bg-green-200');
        });
        toggleSelectMode(); // keluar select mode
    }
}

// BULK PARTIAL
async function bulkPartial() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checked).map(cb => cb.value);
    if (ids.length === 0) return;


    const response = await fetch('/sales/bulk-color', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ ids, row_color: 'partial' })
    });

    const result = await response.json();
    if (result.success) {
        checked.forEach(cb => {
            const row = cb.closest('tr');
            row.classList.remove('bg-green-200', 'bg-yellow-200');
            row.classList.add('bg-yellow-200');
        });
        toggleSelectMode();
    }
}

// RESET WARNA
async function bulkResetColor() {

    const checked = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checked).map(cb => cb.value);

    if (ids.length === 0) return;

    const response = await fetch('/sales/bulk-color', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            ids,
            row_color: null
        })
    });

    const result = await response.json();

    if(result.success){

        checked.forEach(cb => {
            const row = cb.closest('tr');

            row.classList.remove('bg-green-200');
            row.classList.remove('bg-yellow-200');
        });

        toggleSelectMode();
    }
}


// EDIT (1 row)
function editSelected() {

    const checked =
        document.querySelector('.row-checkbox:checked');

    if (!checked) {
        alert('Pilih 1 data');
        return;
    }

    const row = checked.closest('tr');

    row.querySelectorAll('.view-mode').forEach(el => {
        el.classList.add('hidden');
    });

    row.querySelectorAll('.edit-mode').forEach(el => {
        el.classList.remove('hidden');
    });

    const btn = document.getElementById('btnEdit');

    btn.textContent = 'SAVE';
    btn.classList.remove('bg-gray-400');
    btn.classList.add('bg-green-500');

    btn.onclick = () => saveSelected(row);
}

function saveSelected(row) {

    const id = row.dataset.id;

    const formData = new FormData();

    row.querySelectorAll('.edit-mode').forEach(el => {

    if (
        el.tagName === 'INPUT' ||
        el.tagName === 'SELECT' ||
        el.tagName === 'TEXTAREA'
    ) {
        formData.append(el.name, el.value);
    }

    });

    formData.append('_method', 'PUT');

    for (let pair of formData.entries()) {
    console.log(pair[0], pair[1]);
    }

    fetch('/sales/' + id + '/inline-update', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN':
                document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
        },
        body: formData
    })
    .then(response => response.json())
    .then(result => {

    const amountSpan = row.querySelector('.amount-idr');
const hedgingSpan = row.querySelector('.hedging-rate');
const usdSpan = row.querySelector('.amount-usd');
const inputAmount = row.querySelector('input[name="amount"]');

amountSpan.textContent =
    Number(inputAmount.value).toLocaleString('id-ID');

hedgingSpan.textContent =
    Number(result.data.hedging_rate).toLocaleString('id-ID');

usdSpan.textContent =
    Number(result.data.amount_usd).toLocaleString('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

row.querySelectorAll('td').forEach(td => {

    const span = td.querySelector('.view-mode');
    const input = td.querySelector('.edit-mode');

    if (span && input) {

    switch (input.name) {

        case 'amount':
        case 'hedging_rate':
            // sudah diupdate di atas
            break;

        default:
            span.textContent = input.value;
    }
    }
});

    row.querySelectorAll('.view-mode').forEach(el => {
        el.classList.remove('hidden');
    });

    row.querySelectorAll('.edit-mode').forEach(el => {
        el.classList.add('hidden');
    });

    const btn = document.getElementById('btnEdit');

    btn.textContent = 'EDIT';
    btn.onclick = editSelected;

    btn.classList.remove('bg-green-500');
    btn.classList.add('bg-blue-500');

    toggleSelectMode(); // keluar dari select mode

    

    })
    .catch(error => {
        console.error(error);
        alert('Gagal update');
    });
}
</script>

@endsection