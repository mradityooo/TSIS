@extends('layouts.app')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">SUMMARY</h1>

    {{-- BY REGION --}}
    <div class="mb-10">
        <h2 class="text-xl font-bold mb-3">By Region</h2>

        <table class="w-full border border-collapse">
            <thead class="bg-yellow-400">
                <tr>
                    <th class="border p-2">Region</th>
                    <th class="border p-2">Total Qty Possible</th>
                    <th class="border p-2">Total Qty 20T</th>
                    <th class="border p-2">Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach($byRegion as $row)
                <tr>
                    <td class="border p-2">{{ $row->by_region ?? '-' }}</td>

                    <td class="border p-2">
                        {{ number_format($row->total_possible) }}
                    </td>

                    <td class="border p-2">
                        {{ number_format($row->total_20t) }}
                    </td>

                    <td class="border p-2">
                        {{ number_format($row->total_amount) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection