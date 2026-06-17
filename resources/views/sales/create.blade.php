<x-app-layout>
<h2>Input Data</h2>

<form method="POST" action="{{ route('sales.store') }}">
    @csrf

    <input type="text" name="sales_leader" placeholder="Sales Leader"><br>
    <input type="text" name="area" placeholder="Area"><br>
    <input type="text" name="ppsr" placeholder="PPSR"><br>
    <input type="text" name="end_dest" placeholder="End Destination"><br>
    <input type="text" name="customer" placeholder="Customer"><br>
    <input type="text" name="pp_st" placeholder="PP/ST"><br>
    <input type="text" name="model" placeholder="Model"><br>
    <input type="text" name="possible_invoice" placeholder="Possible Invoice"><br>
    <input type="text" name="top_down" placeholder="Top Down"><br>
    <input type="number" name="amount" placeholder="Amount"><br>
    <input type="text" name="top" placeholder="Top"><br>
    <input type="text" name="serial_number" placeholder="Serial Number"><br>
    <input type="text" name="update" placeholder="Update"><br>
    <input type="text" name="confidence_level" placeholder="Confidence"><br>
    <input type="text" name="target_invoice" placeholder="Target Invoice"><br>

    <button type="submit">Simpan</button>
</form>
</x-app-layout>