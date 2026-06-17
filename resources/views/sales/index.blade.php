<x-app-layout>
<h2>Data Sales</h2>

<a href="/sales/create">+ Input Data</a>

<table border="1">
<tr>
    <th>Sales</th>
    <th>Area</th>
    <th>Customer</th>
    <th>Amount</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->sales_leader }}</td>
    <td>{{ $d->area }}</td>
    <td>{{ $d->customer }}</td>
    <td>{{ $d->amount }}</td>
</tr>
@endforeach
</table>
</x-app-layout>