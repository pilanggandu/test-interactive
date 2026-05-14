<form action="{{ route('stock.store') }}" method="POST">
    @csrf
    <input type="text" name="sku" placeholder="Enter SKU">
    <input type="number" name="quantity" placeholder="Enter Quantity">
    <button type="submit">Save</button>
</form>

<button><a href="{{ route('stock.report') }}">Go to Report 1 (Duplicate)</a></button>
<button><a href="{{ route('stock.report2') }}">Go to Report 2 (Stocks)</a></button>
