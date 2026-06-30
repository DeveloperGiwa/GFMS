@extends('layouts.app')

@section('content')

<div style="background:white; padding:20px; border-radius:10px; margin-bottom:20px;">
    <h2>Record Sale</h2>

    <form method="POST" action="/sales">
        @csrf

        <input type="date" name="sales_date" required>
        <input type="number" name="bags_sold" placeholder="Bags Sold" required>
        <input type="number" step="0.01" name="price_per_bag" placeholder="Price per Bag" required>

        <button type="submit">Save Sale</button>
    </form>
</div>

<div style="background:white; padding:20px; border-radius:10px;">
    <h2>Sales History</h2>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Date</th>
            <th>Bags Sold</th>
            <th>Price</th>
            <th>Total</th>
        </tr>

        @foreach($sales as $sale)
        <tr>
            <td>{{ $sale->sales_date }}</td>
            <td>{{ $sale->bags_sold }}</td>
            <td>{{ $sale->price_per_bag }}</td>
            <td>{{ $sale->total_amount }}</td>
        </tr>
        @endforeach
    </table>
</div>

@endsection
