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

.filter-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:20px;
}

.filter-btn{
    padding:10px 18px;
    border:none;
    border-radius:30px;
    background:#f1f5f9;
    cursor:pointer;
    font-weight:600;
}

.filter-btn:hover{
    background:#2563eb;
    color:#fff;
}

.active-filter{
    background:#2563eb !important;
    color:#fff;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.form-grid input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
}

.btn-primary{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:10px;
    cursor:pointer;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.summary-item{
    display:flex;
    justify-content:space-between;
    padding:14px 0;
    border-bottom:1px solid #eee;
}

.summary-item:last-child{
    border-bottom:none;
}

</style>

<div class="page-header">

    <h2>📈 Profit & Loss Report</h2>

    <p>

        Financial performance analysis and profitability report.

    </p>

</div>

<div class="cards">

    <div class="card">

        <h3>Total Revenue</h3>

        <div class="card-value" style="color:#16a34a;">

            {{ formatMoney($revenue) }}

        </div>

    </div>

    <div class="card">

        <h3>Production Cost</h3>

        <div class="card-value" style="color:#dc2626;">

            {{ formatMoney($productionCost) }}

        </div>

    </div>

    <div class="card">

        <h3>Operating Expenses</h3>

        <div class="card-value" style="color:#ea580c;">

            {{ formatMoney($operatingExpenses) }}

        </div>

    </div>

        <div class="card">

        <h3>Total Expenses</h3>

        <div class="card-value" style="color:#ea580c;">

            {{ formatMoney($totalExpenses) }}

        </div>

    </div>


    <div class="card">

        <h3>Gross Profit</h3>

        <div class="card-value" style="color:#2563eb;">

            {{ formatMoney($grossProfit) }}

        </div>

    </div>

    <div class="card">

        <h3>Net Profit</h3>

        <div class="card-value" style="color:{{ $netProfit >= 0 ? '#16a34a' : '#dc2626' }};">

            {{ formatMoney($netProfit) }}

        </div>

    </div>

</div>

<div class="section-card">

    <h3>📅 Report Filter</h3>

    <form method="GET">

        @php

        $periods=[
        'today'=>'Today',
        'yesterday'=>'Yesterday',
        'this_week'=>'This Week',
        'last_week'=>'Last Week',
        'this_month'=>'This Month',
        'last_month'=>'Last Month',
        'this_year'=>'This Year'
        ];

        @endphp

        <div class="filter-buttons">

            @foreach($periods as $value=>$label)

                <button
                    type="submit"
                    name="filter"
                    value="{{ $value }}"
                    class="filter-btn {{ $filter==$value ? 'active-filter':'' }}">

                    {{ $label }}

                </button>

            @endforeach

        </div>

        <hr><br>

        <div class="form-grid">

            <div>

                <label>From</label>

                <input
                    type="date"
                    name="from"
                    value="{{ request('from') }}">

            </div>

            <div>

                <label>To</label>

                <input
                    type="date"
                    name="to"
                    value="{{ request('to') }}">

            </div>

            <div style="display:flex;align-items:end;">

                <button
                    class="btn-primary"
                    type="submit"
                    name="filter"
                    value="custom"
                    style="width:100%;">

                    Generate Report

                </button>

            </div>

        </div>

    </form>

</div>

<div class="section-card">

    <h3>💰 Financial Summary</h3>

<div class="summary-item">

    <span>Total Revenue</span>

    <strong style="color:#16a34a;">

        {{ formatMoney($revenue) }}

    </strong>

</div>

<div class="summary-item">

    <span>Production Cost</span>

    <strong style="color:#ea580c;">

        {{ formatMoney($productionCost) }}

    </strong>

</div>


<div class="summary-item">

    <span>Operating Expenses</span>

    <strong style="color:#ea580c;">

        {{ formatMoney($operatingExpenses) }}

    </strong>

</div>

<div class="summary-item">

    <span>Total Expenses</span>

    <strong style="color:#dc2626;">

        {{ formatMoney($totalExpenses) }}

    </strong>

</div>

<div class="summary-item">

    <span>Gross Profit</span>

    <strong style="color:#2563eb;">

        {{ formatMoney($grossProfit) }}

    </strong>

</div>

<div class="summary-item">

    <span><strong>Net Profit</strong></span>

    <strong style="color:{{ $netProfit >= 0 ? '#16a34a' : '#dc2626' }};font-size:18px;">

        {{ formatMoney($netProfit) }}

    </strong>

</div>

</div>

<div class="section-card">

    <h3>📊 Profit Analysis</h3>

    <div class="cards">

        <div class="card">

            <h3>Gross Profit Margin</h3>

            <div class="card-value">

                {{ number_format($grossProfitMargin,1) }}%

            </div>

        </div>

        <div class="card">

            <h3>Net Profit Margin</h3>

            <div class="card-value">

                {{ number_format($netProfitMargin,1) }}%

            </div>

        </div>

        <div class="card">

            <h3>Production Cost / Bag</h3>

            <div class="card-value">

                {{ formatMoney($costPerBag,2) }}

            </div>

        </div>

        <div class="card">

            <h3>Revenue / Bag</h3>

            <div class="card-value">

                {{ formatMoney($revenuePerBag,2) }}

            </div>

        </div>

    </div>

</div>

<x-report-actions
    title="Profit Report"
    :exportRoute="route('reports.profit.export.csv')" />

@endsection
