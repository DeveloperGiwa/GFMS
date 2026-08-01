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

<div class="cards">

    

    <!-- Production -->

    <div class="card">

        <h3>🏭 Production Today</h3>

        <div class="card-value">
            {{ number_format($productionToday) }}
        </div>

        <div style="height:4px;background:#38bdf8;border-radius:10px;"></div>

        <div class="trend" style="color:#22c55e;">
            ▲ Production completed today
        </div>

    </div>

    <!-- Today's Sales -->

    <div class="card">

        <h3>🛒 Today's Sales</h3>

        <div class="card-value">

            {{ number_format($salesToday) }}

        </div>

        <div style="font-size:14px;color:#64748b;">

            Revenue:
            <strong>
                ₦{{ number_format($revenueToday) }}
            </strong>

        </div>

        <div style="height:4px;background:#22c55e;border-radius:10px;margin-top:15px;"></div>

        <div class="trend" style="color:#22c55e;">

            ▲ Bags sold today

        </div>

    </div>

    <!-- Production Cost -->

    <div class="card">

        <h3>🏭 Today's Production Cost</h3>

        <div class="card-value">

            ₦{{ number_format($productionCostToday) }}

        </div>

        <div style="height:4px;background:#ef4444;border-radius:10px;"></div>

        <div class="trend" style="color:#ef4444;">

            ▼ Direct production expenses

        </div>

    </div>

    <!-- Stock -->

    <div class="card">

        <h3>📦 Current Stock</h3>

        <div class="card-value">

            {{ number_format($stock) }}

        </div>

        <div style="font-size:13px;color:#64748b;">
            Total inventory
        </div>

        <hr style="margin:15px 0;border:none;border-top:1px solid #eee;">

        @foreach($products as $product)

@php
$qty = $productStocks[$product->id];
@endphp

<div style="margin-bottom:18px;">

    <div class="stock-item">

        <span><strong>{{ $product->name }}</strong></span>

        <strong>

            {{ number_format($qty) }}
            {{ $product->unit }}

        </strong>

    </div>

    <div style="
        background:#e5e7eb;
        height:8px;
        border-radius:20px;
        overflow:hidden;
        margin-top:6px;
    ">

        <div style="
            width:{{ min(($qty/2000)*100,100) }}%;
            height:100%;
            background:
            {{ $qty<100 ? '#ef4444' : ($qty<500 ? '#f59e0b' : '#22c55e') }};
        "></div>

    </div>

    <small style="
        color:
        {{ $qty<100 ? '#ef4444' : ($qty<500 ? '#f59e0b' : '#16a34a') }};
        font-weight:600;
    ">

        @if($qty<100)

            🔴 Critical Stock

        @elseif($qty<500)

            🟡 Low Stock

        @else

            🟢 Healthy Stock

        @endif

    </small>

</div>

@endforeach

        <div class="trend" style="color:#2563eb;">
            ✔ Automatically updated
        </div>

    </div>

    <!-- Gross Profit -->

    <div class="card">

        <h3>📈 Today's Gross Profit</h3>

        <div class="card-value">

            ₦{{ number_format($grossProfitToday) }}

        </div>

        <div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

        @if($grossProfitToday >= 0)

            <div class="trend" style="color:green;">

                ▲ Positive production performance

            </div>

        @else

            <div class="trend" style="color:red;">

                ▼ Production operating at a loss

            </div>

        @endif

    </div>

</div>

<hr style="margin:35px 0;border:none;border-top:1px solid #e5e7eb;">

<h2 style="margin-bottom:20px;">
📈 Annual Performance
</h2>

<div class="cards">

    <div class="card">

        <h3>💰 Annual Revenue</h3>

        <div class="card-value">

            ₦{{ number_format($revenueYear) }}

        </div>

    </div>

    <div class="card">

        <h3>🏭 Annual Production Cost</h3>

        <div class="card-value">

            ₦{{ number_format($productionCostYear) }}

        </div>

    </div>

    <div class="card">

        <h3>📈 Annual Gross Profit</h3>

        <div class="card-value">

            ₦{{ number_format($grossProfitYear) }}

        </div>

    </div>

    <div class="card">

        <h3>💵 Annual Net Profit</h3>

        <div class="card-value">

            ₦{{ number_format($netProfitYear) }}

        </div>

    </div>

</div>

<hr style="margin:35px 0;border:none;border-top:1px solid #e5e7eb;">

<h2 style="margin-bottom:20px;">
    📊 Financial Intelligence
</h2>

<div class="cards">

    <!-- Monthly Sales -->

    <div class="card">

        <h3>🛒 Monthly Sales</h3>

        <div class="card-value">

            {{ number_format($salesMonth) }}

        </div>

        <div style="font-size:14px;color:#64748b;">

            Revenue:
            <strong>
                ₦{{ number_format($revenueMonth) }}
            </strong>

        </div>

        <div style="height:4px;background:#22c55e;border-radius:10px;margin-top:15px;"></div>

        <div class="trend" style="color:#22c55e;">

            ▲ Bags sold this month

        </div>

    </div>

    <!-- Monthly Production cost -->

    <div class="card">

        <h3>🏭 Monthly Production Cost</h3>

        <div class="card-value">

            ₦{{ number_format($productionCostMonth) }}

        </div>

        <div style="height:4px;background:#ef4444;border-radius:10px;"></div>

    </div>

    <div class="card">

    <h3>🏢 Monthly Expenses</h3>

    <div class="card-value">

        ₦{{ number_format($monthlyExpenseMonth) }}

    </div>

    <div style="height:4px;background:#f59e0b;border-radius:10px;"></div>

</div>

    <!-- Monthly Gross Profit -->

    <div class="card">

        <h3>📈 Monthly Gross Profit</h3>

        <div class="card-value">

            ₦{{ number_format($grossProfitMonth) }}

        </div>

        <div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

    </div>

    <!-- Monthly Net Profit -->

    <div class="card">

        <h3>💰 Monthly Net Profit</h3>

        <div class="card-value">

            ₦{{ number_format($netProfitMonth) }}

        </div>

        <div style="height:4px;background:#10b981;border-radius:10px;"></div>

    </div>

    <!-- Cost Per Bag -->

    <div class="card">

        <h3>🏭 Cost Per Bag</h3>

        <div class="card-value">
            ₦{{ number_format($costPerBag,2) }}
        </div>

        <div style="height:4px;background:#f97316;border-radius:10px;"></div>

    </div>

    <!-- Revenue Per Bag -->

    <div class="card">

        <h3>💵 Revenue Per Bag</h3>

        <div class="card-value">
            ₦{{ number_format($revenuePerBag,2) }}
        </div>

        <div style="height:4px;background:#06b6d4;border-radius:10px;"></div>

    </div>

    <div class="card">

    <h3>💰 Net Profit Per Bag</h3>

    <div class="card-value">

        ₦{{ number_format($netProfitPerBag,2) }}

    </div>

    <div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

</div>

    <!-- Profit Margin -->

    <div class="card">

        <h3>📊 Gross Profit Margin</h3>

        <div class="card-value">

            {{ number_format($grossProfitMargin,1) }}%

        </div>

        <div style="height:4px;background:#06b6d4;border-radius:10px;"></div>

    </div>

    <div class="card">

    <h3>📉 Net Profit Margin</h3>

    <div class="card-value">

        {{ number_format($netProfitMargin,1) }}%

    </div>

    <div style="height:4px;background:#10b981;border-radius:10px;"></div>

</div>
</div>
@endsection
