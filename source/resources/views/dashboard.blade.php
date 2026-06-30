@extends('layouts.app')

@section('content')

<div style="display:grid; grid-template-columns:repeat(2,1fr); gap:20px;">

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Today's Production</h3>
        <h1>{{ $todayProduction ?? 0 }} Bags</h1>
    </div>

    <div style="background:white; padding:20px; border-radius:10px;">
        <h3>Total Production</h3>
        <h1>{{ $totalProduction ?? 0 }} Bags</h1>
    </div>

</div>

@endsection
