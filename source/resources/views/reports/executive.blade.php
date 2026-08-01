@extends('layouts.app')

@section('content')

<style>

.page-header{
    background:#fff;
    padding:25px 30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.page-header h2{
    margin:0;
    font-size:30px;
}

.page-header p{
    margin-top:8px;
    color:#64748b;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
    align-items:start;
}

.card{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.card h3{
    margin:0;
    font-size:15px;
    color:#64748b;
}

.card-value{
    font-size:30px;
    font-weight:bold;
    margin:15px 0;
}

.section-card{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.section-card h3{
    margin:0 0 28px;
    font-size:22px;
    font-weight:700;
    color:#1e293b;
    padding-bottom:12px;
    border-bottom:1px solid #e5e7eb;
}

table{
    width:100%;
    min-width:700px;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:#fff;
}

th,td{
    padding:15px 18px;
    border-bottom:1px solid #eee;
}

tr:nth-child(even){
    background:#f8fafc;
}

.summary-item{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #eee;
}

.summary-item:last-child{
    border-bottom:none;
}

.trend{
    font-size:13px;
    font-weight:600;
}

.status-card{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    border-radius:18px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 12px 35px rgba(37,99,235,.25);
}

.status-card h2{
    margin:0;
    font-size:28px;
}

.status-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-top:20px;
}

.status-item strong{
    display:block;
    font-size:28px;
    margin-top:8px;
}
.kpi-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.health-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

@media(max-width:1100px){
    .health-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:650px){
    .health-grid{
        grid-template-columns:1fr;
    }
}

.report-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

</style>

<div class="page-header">

    <h2>👑 Executive Report</h2>

    <p>

        Complete factory performance overview for management.

    </p>

</div>

{{-- CEO STATUS --}}

<div class="status-card">

    <h2>{{ $factoryHealth }}</h2>

    <p style="margin-top:8px;opacity:.9;">

        Overall Factory Health

    </p>

    <div class="status-grid">

        <div class="status-item">

            Today's Revenue

            <strong>

                ₦{{ number_format($revenueToday) }}

            </strong>

        </div>

        <div class="status-item">

            Today's Net Profit

            <strong>

                ₦{{ number_format($netProfitToday) }}

            </strong>

        </div>

        <div class="status-item">

            Health Score

            <strong>

                {{ $score }}/100

            </strong>

        </div>

        <div class="status-item">

            Updated

            <strong style="font-size:18px;">

                {{ now()->format('d M Y h:i A') }}

            </strong>

        </div>

    </div>

</div>

{{-- DAILY KPI --}}

<div class="cards">

    <div class="card">

        <h3>🏭 Production Today</h3>

        <div class="card-value">

            {{ number_format($productionToday) }}

        </div>

        @php($t = $trend($productionToday,$productionYesterday))

        <div class="trend" style="color:{{ $t['color'] }};">

            {{ $t['icon'] }}

            {{ $t['percent'] }}%

            vs Yesterday

        </div>

    </div>

    <div class="card">

        <h3>🛒 Sales Today</h3>

        <div class="card-value">

            {{ number_format($salesToday) }}

        </div>

        @php($t = $trend($salesToday,$salesYesterday))

        <div class="trend" style="color:{{ $t['color'] }};">

            {{ $t['icon'] }}

            {{ $t['percent'] }}%

            vs Yesterday

        </div>

    </div>

    <div class="card">

        <h3>💰 Revenue Today</h3>

        <div class="card-value">

            ₦{{ number_format($revenueToday) }}

        </div>

        @php($t = $trend($revenueToday,$revenueYesterday))

        <div class="trend" style="color:{{ $t['color'] }};">

            {{ $t['icon'] }}

            {{ $t['percent'] }}%

            vs Yesterday

        </div>

    </div>

    <div class="card">

        <h3>💸 Expenses Today</h3>

        <div class="card-value">

            ₦{{ number_format($expenseToday) }}

        </div>

        @php($t = $trend($expenseToday,$expenseYesterday))

        <div class="trend" style="color:{{ $t['color'] }};">

            {{ $t['icon'] }}

            {{ $t['percent'] }}%

            vs Yesterday

        </div>

    </div>

    <div class="card">

        <h3>📈 Net Profit Today</h3>

        <div class="card-value">

            ₦{{ number_format($netProfitToday) }}

        </div>

        @php($t = $trend($netProfitToday,$netProfitYesterday))

        <div class="trend" style="color:{{ $t['color'] }};">

            {{ $t['icon'] }}

            {{ $t['percent'] }}%

            vs Yesterday

        </div>

    </div>

</div>

{{-- MONTHLY PERFORMANCE --}}

<div class="section-card">

    <h3>📊 Monthly Performance (vs Last Month)</h3>

    <div class="cards">

        <div class="card">

            <h3>Production</h3>

            <div class="card-value">

                {{ number_format($productionMonth) }}

            </div>

            @php($t = $trend($productionMonth,$productionLastMonth))

            <div class="trend" style="color:{{ $t['color'] }};">

                {{ $t['icon'] }} {{ $t['percent'] }}%

                vs Last Month

            </div>

        </div>

        <div class="card">

            <h3>Sales</h3>

            <div class="card-value">

                {{ number_format($salesMonth) }}

            </div>

            @php($t = $trend($salesMonth,$salesLastMonth))

            <div class="trend" style="color:{{ $t['color'] }};">

                {{ $t['icon'] }} {{ $t['percent'] }}%

                vs Last Month

            </div>

        </div>

        <div class="card">

            <h3>Revenue</h3>

            <div class="card-value">

                ₦{{ number_format($revenueMonth) }}

            </div>

            @php($t = $trend($revenueMonth,$revenueLastMonth))

            <div class="trend" style="color:{{ $t['color'] }};">

                {{ $t['icon'] }} {{ $t['percent'] }}%

                vs Last Month

            </div>

        </div>

        <div class="card">

            <h3>Expenses</h3>

            <div class="card-value">

                ₦{{ number_format($expenseMonth) }}

            </div>

            @php($t = $trend($expenseMonth,$expenseLastMonth))

            <div class="trend" style="color:{{ $t['color'] }};">

                {{ $t['icon'] }} {{ $t['percent'] }}%

                vs Last Month

            </div>

        </div>

        <div class="card">

            <h3>Net Profit</h3>

            <div class="card-value">

                ₦{{ number_format($netProfitMonth) }}

            </div>

            @php($t = $trend($netProfitMonth,$netProfitLastMonth))

            <div class="trend" style="color:{{ $t['color'] }};">

                {{ $t['icon'] }} {{ $t['percent'] }}%

                vs Last Month

            </div>

        </div>

    </div>

</div>

{{-- FACTORY HEALTH --}}

<div class="section-card">

    <h3>🏭 Factory Health</h3>

    <div class="health-grid">

        <div class="card">

            <h3>Overall Health</h3>

            <div class="card-value">

                {{ $factoryHealth }}

            </div>

        </div>

        <div class="card">

            <h3>Inventory</h3>

            <div class="card-value">

                {{ number_format($totalStock) }}

            </div>

            <small>Current Bags in Stock</small>

        </div>

        <div class="card">

            <h3>Low Stock</h3>

            <div class="card-value" style="color:#ea580c;">

                {{ $lowStock }}

            </div>

            <small>Products</small>

        </div>

        <div class="card">

            <h3>Out of Stock</h3>

            <div class="card-value" style="color:#dc2626;">

                {{ $outOfStock }}

            </div>

            <small>Products</small>

        </div>

    </div>

</div>

{{-- TOP SELLING PRODUCTS --}}

<div class="section-card">

    <h3>🏆 Top Selling Products</h3>

    <div style="overflow-x:auto;">

        <table>

            <thead>

                <tr>

                    <th style="text-align:left;">Product</th>
                    <th style="text-align:right;">Bags Sold</th>
                    <th style="text-align:right;">Revenue</th>

                </tr>

            </thead>

            <tbody>

            @forelse($topProducts as $item)

                <tr>

                    <td style="font-weight:600;">

                        {{ $item->product->name ?? 'Unknown Product' }}

                    </td>

                    <td style="text-align:right;">

                        {{ number_format($item->bags_sold) }}

                    </td>

                    <td style="text-align:right;font-weight:bold;color:#16a34a;">

                        ₦{{ number_format($item->revenue) }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" style="text-align:center;color:#94a3b8;padding:30px;">

                        No sales data available.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- SMART BUSINESS INSIGHTS --}}

<div class="section-card">

    <h3>💡 Smart Business Insights</h3>

    @forelse($insights as $insight)

        <div class="summary-item">

            <div style="display:flex;gap:12px;align-items:flex-start;">

                <span style="font-size:22px;">💡</span>

                <span>{{ $insight }}</span>

            </div>

        </div>

    @empty

        <div style="text-align:center;padding:25px;color:#94a3b8;">

            No insights available.

        </div>

    @endforelse

</div>

{{-- REPORT ACTIONS --}}

<x-report-actions
    title="Executive Report"
    :exportRoute="route('reports.executive.export.csv')" />

@endsection

