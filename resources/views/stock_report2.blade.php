<h1>Stock Report 2 (Stocks)</h1>
<table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>SKU</th>
            <th>Total Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stocks->get() as $stock)
            <tr>
                <td>{{ $stock->name }}</td>
                <td>{{ $stock->sku }}</td>
                <td>{{ $stock->quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<button><a href="{{ route('stock.report') }}">Go to Report 1</a></button>
<button><a href="{{ route('stock.create') }}">Form Input</a></button>
