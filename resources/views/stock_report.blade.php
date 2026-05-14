<h1>Stock Report 1 (Duplicate)</h1>
<table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>SKU</th>
            <th>Total Duplicate</th>
            <th>Total Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stocks->get() as $stock)
            <tr>
                <td>{{ $stock->name }}</td>
                <td>{{ $stock->sku }}</td>
                <td>{{ $stock->total_duplicate }}</td>
                <td>{{ $stock->total_quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<button><a href="{{ route('stock.report2') }}">Go to Report 2</a></button>
<button><a href="{{ route('stock.create') }}">Form Input</a></button>
