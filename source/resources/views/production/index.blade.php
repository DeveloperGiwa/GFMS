@extends('layouts.app')

@section('content')

<div style="background:white; padding:20px; border-radius:10px; margin-bottom:20px;">
    <h2>Record Production</h2>

    <form method="POST" action="/production">
        @csrf

        <input type="date" name="production_date" required>
        <input type="number" name="bags_produced" placeholder="Bags Produced" required>
        <input type="number" name="damaged_bags" placeholder="Damaged Bags">
        <input type="text" name="machine" placeholder="Machine Used">
        <input type="text" name="notes" placeholder="Notes">

        <button type="submit">Save Production</button>
    </form>
</div>

<div style="background:white; padding:20px; border-radius:10px;">
    <h2>Production History</h2>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Date</th>
            <th>Bags</th>
            <th>Damaged</th>
            <th>Machine</th>
            <th>Notes</th>
        </tr>

        @foreach($productions as $prod)
        <tr>
            <td>{{ $prod->production_date }}</td>
            <td>{{ $prod->bags_produced }}</td>
            <td>{{ $prod->damaged_bags }}</td>
            <td>{{ $prod->machine }}</td>
            <td>{{ $prod->notes }}</td>
        </tr>
        @endforeach
    </table>
</div>

@endsection
