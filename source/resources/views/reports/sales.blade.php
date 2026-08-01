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
    font-size:28px;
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
    margin:18px 0;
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
    padding-bottom:12px;
    border-bottom:1px solid #e5e7eb;
    font-size:22px;
}

.filter-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}

.filter-btn{
    background:#f1f5f9;
    color:#334155;
    border:none;
    padding:10px 18px;
    border-radius:30px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}

.filter-btn:hover{
    background:#2563eb;
    color:white;
}

.active-filter{
    background:#2563eb!important;
    color:white!important;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.form-grid input{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:10px;
}

.btn-primary{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#f8fafc;
}

th,td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
}

th{
    text-align:left;
}

.text-right{
    text-align:right;
}

</style>

<div class="page-header">

<h2>💰 Sales Report</h2>

<p>

Analyse sales performance, revenue and customer purchases.

</p>

</div>

<div class="cards">

<div class="card">

<h3>🛒 Today's Sales</h3>

<div class="card-value">

{{ number_format($todaySales) }}

</div>

<div style="height:4px;background:#22c55e;border-radius:10px;"></div>

</div>

<div class="card">

<h3>💵 Today's Revenue</h3>

<div class="card-value">

₦{{ number_format($todayRevenue) }}

</div>

<div style="height:4px;background:#2563eb;border-radius:10px;"></div>

</div>

<div class="card">

<h3>📅 Monthly Sales</h3>

<div class="card-value">

{{ number_format($monthSales) }}

</div>

<div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

</div>

<div class="card">

<h3>💰 Monthly Revenue</h3>

<div class="card-value">

₦{{ number_format($monthRevenue) }}

</div>

<div style="height:4px;background:#f59e0b;border-radius:10px;"></div>

</div>

<div class="card">

<h3>👥 Customers</h3>

<div class="card-value">

{{ number_format($customers) }}

</div>

<div style="height:4px;background:#06b6d4;border-radius:10px;"></div>

</div>

<div class="card">

<h3>🏷 Average Price</h3>

<div class="card-value">

₦{{ number_format($averagePrice,2) }}

</div>

<div style="height:4px;background:#ef4444;border-radius:10px;"></div>

</div>

</div>

<div class="section-card">

<h3>📅 Sales Period</h3>

<form method="GET">

@php

$periods=[

'today'=>'Today',

'yesterday'=>'Yesterday',

'this_week'=>'This Week',

'last_week'=>'Last Week',

'this_month'=>'This Month',

'last_month'=>'Last Month',

'this_year'=>'This Year',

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

<hr style="margin:25px 0">

<div class="form-grid">

<div>

<label>From</label>

<input type="date" name="from">

</div>

<div>

<label>To</label>

<input type="date" name="to">

</div>

<div style="display:flex;align-items:end;">

<button

class="btn-primary"

type="submit"

name="filter"

value="custom">

Confirm

</button>

</div>

</div>

</form>

</div>

{{-- SALES HISTORY --}}

<div class="section-card">

<h3>📋 Sales History</h3>

<div style="overflow-x:auto;">

<table>

<thead>

<tr>

<th>Date</th>

<th>Invoice</th>

<th>Customer</th>

<th>Product</th>

<th class="text-right">Bags</th>

<th class="text-right">Price</th>

<th class="text-right">Amount</th>

<th>Payment</th>

</tr>

</thead>

<tbody>

@forelse($sales as $sale)

<tr>

<td>

{{ \Carbon\Carbon::parse($sale->sales_date)->format('d M Y') }}

</td>

<td>

{{ $sale->invoice_no ?: '-' }}

</td>

<td>

{{ $sale->customer_name ?: 'Walk-in Customer' }}

</td>

<td>

{{ $sale->product->name ?? '-' }}

</td>

<td class="text-right">

{{ number_format($sale->bags_sold) }}

</td>

<td class="text-right">

₦{{ number_format($sale->price_per_bag,2) }}

</td>

<td class="text-right">

<strong>

₦{{ number_format($sale->total_amount,2) }}

</strong>

</td>

<td>

{{ $sale->payment_method ?: '-' }}

</td>

</tr>

@empty

<tr>

<td colspan="8"

style="text-align:center;padding:35px;color:#94a3b8;">

No sales found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

{{-- PRODUCT SUMMARY --}}

<div class="section-card">

<h3>📦 Sales Summary by Product</h3>

<div style="overflow-x:auto;">

<table>

<thead>

<tr>

<th>Product</th>

<th class="text-right">Bags Sold</th>

<th class="text-right">Revenue</th>

</tr>

</thead>

<tbody>

@forelse($summary as $item)

<tr>

<td>

{{ $item->product->name ?? '-' }}

</td>

<td class="text-right">

<strong>

{{ number_format($item->bags) }}

</strong>

</td>

<td class="text-right">

<strong style="color:#16a34a;">

₦{{ number_format($item->revenue,2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="3"

style="text-align:center;padding:30px;color:#94a3b8;">

No summary available.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

{{-- CUSTOMER SUMMARY --}}

<div class="section-card">

<h3>👥 Customer Summary</h3>

<div style="overflow-x:auto;">

<table>

<thead>

<tr>

<th>Customer</th>

<th class="text-right">Bags Purchased</th>

<th class="text-right">Amount Spent</th>

</tr>

</thead>

<tbody>

@php

$customers = $sales
    ->groupBy('customer_name')
    ->map(function($rows){

        return [

            'bags'=>$rows->sum('bags_sold'),

            'amount'=>$rows->sum('total_amount')

        ];

    });

@endphp

@forelse($customers as $customer=>$item)

<tr>

<td>

{{ $customer ?: 'Walk-in Customer' }}

</td>

<td class="text-right">

<strong>

{{ number_format($item['bags']) }}

</strong>

</td>

<td class="text-right">

<strong style="color:#2563eb;">

₦{{ number_format($item['amount'],2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="3"

style="text-align:center;padding:30px;color:#94a3b8;">

No customer data available.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

{{-- QUICK INSIGHTS --}}

<div class="section-card">

<h3>📊 Quick Insights</h3>

<div class="cards">

<div class="card">

<h3>Total Transactions</h3>

<div class="card-value">

{{ number_format($sales->count()) }}

</div>

</div>

<div class="card">

<h3>Total Bags Sold</h3>

<div class="card-value">

{{ number_format($sales->sum('bags_sold')) }}

</div>

</div>

<div class="card">

<h3>Total Revenue</h3>

<div class="card-value">

₦{{ number_format($sales->sum('total_amount'),2) }}

</div>

</div>

<div class="card">

<h3>Average Sale</h3>

<div class="card-value">

₦{{ number_format($sales->avg('total_amount') ?? 0,2) }}

</div>

</div>

</div>

</div>

{{-- REPORT ACTIONS --}}

<x-report-actions
    title="Sales Report"
    :exportRoute="route('reports.sales.export.csv')" />

@endsection
