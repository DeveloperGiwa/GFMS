@extends('layouts.app')

@section('content')

<div style="display:grid; grid-template-columns:repeat(2,1fr); gap:20px;">

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Today's Production</h3>
        <h1>{{ $todayProduction }}</h1>
    </div>

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Today's Sales</h3>
        <h1>{{ $todaySales }}</h1>
    </div>

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Today's Revenue</h3>
        <h1>₦{{ $todayRevenue }}</h1>
    </div>

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Current Stock</h3>
        <h1>{{ $stock }} Bags</h1>
    </div>

</div>

@endsection
