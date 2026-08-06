@extends('layouts.app')

@section('content')

@php
    $hour = now()->format('H');

    if ($hour < 12) {
        $greeting = "🌅 Good Morning";
    } elseif ($hour < 17) {
        $greeting = "☀️ Good Afternoon";
    } else {
        $greeting = "🌙 Good Evening";
    }
@endphp

<style>

.dashboard-header{
    background:white;
    padding:25px 30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.dashboard-header h2{
    margin:0;
    font-size:30px;
}

.dashboard-header p{
    margin-top:8px;
    color:#64748b;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:22px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.25s ease;
}

.card:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(0,0,0,.12);
}

.card h3{
    margin:0;
    font-size:15px;
    color:#64748b;
}

.card-value{
    font-size:32px;
    font-weight:bold;
    margin:18px 0;
}

.trend{
    font-size:13px;
    margin-top:12px;
}

.stock-item{
    display:flex;
    justify-content:space-between;
    margin:8px 0;
    font-size:14px;
}

.stock-item strong{
    color:#2563eb;
}

</style>

<div class="dashboard-header">

    <h2>{{ $greeting }}, Abubakar 👋</h2>

    <p>
        {{ now()->format('l, d F Y') }} <br>
        Geewa Premium Table Water Factory Management System
    </p>

</div>

<!-- ============================= -->
<!-- TODAY KPI SECTION -->
<!-- ============================= -->

<div class="dashboard-header mt-5">

    <h2>📅 Today's Performance</h2>

    <p>
        {{ now()->format('l, d F Y') }}
    </p>

</div>
<div class="row g-4 mt-2">

    <!-- Production Today -->
    <div class="col-lg-4">
        @include('dashboard.cards.production_today')
    </div>

    <!-- Sales Today -->
    <div class="col-lg-4">
        @include('dashboard.cards.sales_today')
    </div>

    <!-- Production Cost -->
    <div class="col-lg-4">
        @include('dashboard.cards.production_cost_today')
    </div>

    <!-- Current Stock -->
    <div class="col-lg-4">
        @include('dashboard.cards.stock_today')
    </div>

    <!-- Revenue -->
    <div class="col-lg-4">
        @include('dashboard.cards.revenue_today')
    </div>

    <!-- Gross Profit -->
    <div class="col-lg-4">
        @include('dashboard.cards.gross_profit_today')
    </div>

</div>

<!-- ============================= -->
<!-- THIS MONTH KPI SECTION -->
<!-- ============================= -->

<div class="dashboard-header mt-5">

    <h2>📅 This Month Performance</h2>

    <p>
        {{ now()->format('F Y') }}
    </p>

</div>

<div class="row g-4 mt-2">

    <!-- Production This Month -->
    <div class="col-lg-4">
        @include('dashboard.month.production_month')
    </div>

    <!-- Sales This Month -->
    <div class="col-lg-4">
        @include('dashboard.month.sales_month')
    </div>

    <!-- Production Cost This Month -->
    <div class="col-lg-4">
        @include('dashboard.month.production_cost_month')
    </div>

    <!-- Revenue -->
    <div class="col-lg-4">
        @include('dashboard.month.revenue_month')
    </div>

    <!-- Gross Profit -->
    <div class="col-lg-4">
       @include('dashboard.month.gross_profit_month')
    </div>

     <!-- Net Profit -->
    <div class="col-lg-4">
        @include('dashboard.month.net_profit_month')
    </div>


</div>


<!-- ============================= -->
<!-- THIS YEAR KPI SECTION -->
<!-- ============================= -->

<div class="dashboard-header mt-5">

    <h2>📊 Annual Performance</h2>

    <p>
        Financial Year {{ now()->format('Y') }}
    </p>

</div>

<div class="row g-4 mt-2">

    <!-- Production This Month -->
    <div class="col-lg-4">
        @include('dashboard.year.production_year')
    </div>

    <!-- Sales This Month -->
    <div class="col-lg-4">
        @include('dashboard.year.sales_year')
    </div>

    <!-- Production Cost This Month -->
    <div class="col-lg-4">
        @include('dashboard.year.production_cost_year')
    </div>

    <!-- Revenue -->
    <div class="col-lg-4">
        @include('dashboard.year.revenue_year')
    </div>

    <!-- Gross Profit -->
    <div class="col-lg-4">
       @include('dashboard.year.gross_profit_year')
    </div>

     <!-- Net Profit -->
    <div class="col-lg-4">
        @include('dashboard.year.net_profit_year')
    </div>


</div>
@endsection
