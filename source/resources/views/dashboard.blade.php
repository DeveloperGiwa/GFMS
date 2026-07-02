@extends('layouts.app')

@section('content')

<style>

.dashboard-header{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.dashboard-header h2{
    margin:0;
}

.dashboard-header p{
    margin-top:8px;
    color:#64748b;
}

.cards{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:18px;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.card h3{
    margin:0;
    color:#64748b;
    font-size:15px;
}

.card-value{
    font-size:30px;
    font-weight:bold;
    margin:18px 0 12px;
}

.trend{
    font-size:12px;
    margin-top:10px;
}

@media (max-width:1200px){
    .cards{
        grid-template-columns:repeat(2,1fr);
    }
}

@media (max-width:700px){
    .cards{
        grid-template-columns:1fr;
    }
}

</style>

<div class="dashboard-header">

    <h2>Welcome Back 👋</h2>

    <p>
        Geewa Premium Table Water Factory Management System
    </p>

</div>

<div class="cards">

    <!-- Production -->

    <div class="card">

        <h3>🏭 Production Today</h3>

        <div class="card-value">
            {{ $productionToday }} Bags
        </div>

        <div style="height:4px;background:#38bdf8;border-radius:10px;"></div>

        <div class="trend" style="color:#22c55e;">
            ▲ Ready for today's production
        </div>

    </div>

    <!-- Revenue -->

    <div class="card">

        <h3>💰 Today's Revenue</h3>

        <div class="card-value">
            ₦{{ number_format($revenueToday) }}
        </div>

        <div style="height:4px;background:#22c55e;border-radius:10px;"></div>

        <div class="trend" style="color:#22c55e;">
            ▲ Sales income today
        </div>

    </div>

    <!-- Expenses -->

    <div class="card">

        <h3>💸 Today's Expenses</h3>

        <div class="card-value">
            ₦{{ number_format($expensesToday) }}
        </div>

        <div style="height:4px;background:#ef4444;border-radius:10px;"></div>

        <div class="trend" style="color:#ef4444;">
            ▼ Factory expenses
        </div>

    </div>

    <!-- Stock -->

    <div class="card">

        <h3>📦 Current Stock</h3>

        <div class="card-value">
            {{ $stock }} Bags
        </div>

        <div style="height:4px;background:#f59e0b;border-radius:10px;"></div>

        <div class="trend" style="color:#2563eb;">
            Inventory available
        </div>

    </div>

    <!-- Profit -->

    <div class="card">

        <h3>📈 Estimated Profit</h3>

        <div class="card-value">
            ₦{{ number_format($profitToday) }}
        </div>

        <div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

        <div class="trend" style="color:#8b5cf6;">
            Business performance
        </div>

    </div>

</div>

@endsection
