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

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
}

th,td{
    padding:12px;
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

</style>

<div class="page-header">

    <h2>💸 Expense Report</h2>

    <p>

        Detailed expense analysis and expenditure report.

    </p>

</div>

{{-- KPI --}}

<div class="cards">

<div class="card">

<h3>
Today's Expense
</h3>

<div class="card-value">
₦{{ number_format($todayExpense) }}
</div>

</div>

<div class="card">

<h3>
Monthly Expense
</h3>

<div class="card-value">
₦{{ number_format($monthExpense) }}
</div>

</div>

<div class="card">

<h3>
Production Expenses
</h3>

<div class="card-value">
₦{{ number_format($productionExpense) }}
</div>

</div>

<div class="card">

<h3>
Monthly Running Expenses
</h3>

<div class="card-value">
₦{{ number_format($monthlyExpense) }}
</div>

</div>

<div class="card">

    <h3>Total Records</h3>

    <div class="card-value">

        {{ number_format($expenses->count()) }}

    </div>

</div>

</div>

{{-- Filter --}}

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

<hr>

<br>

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

{{-- Expense List --}}

<div class="section-card">

<h3>
📋 Expense Details
</h3>

<table>

<thead>

<tr>

<th style="text-align:left;padding-left:18px;">Date</th>

<th style="text-align:left;padding-left:18px;">Category</th>

<th style="text-align:left;padding-left:18px;">Description</th>

<th style="text-align:right;padding-right:18px;">Amount</th>

</tr>

</thead>

<tbody>

@forelse($expenses as $expense)

<tr>

<td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}</td>

<td>{{ $expense->category->name }}</td>

<td>{{ $expense->description }}</td>

<td style="text-align:right;padding-right:18px;font-weight:bold;color:#dc2626;">

₦{{ number_format($expense->amount) }}

</td>

</tr>

@empty

<tr>

<td colspan="4" style="text-align:center;color:#64748b;">

No expenses found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

{{-- Category Summary --}}

<div class="section-card">

<h3>
📊 Category Summary
</h3>

<div style="overflow-x:auto;">

<table>

<thead>

<tr>

<th style="text-align:left;padding-left:18px;">
    Category
</th>

<th style="text-align:center;">
    Entries
</th>

<th style="text-align:right;padding-right:18px;">
    Total Amount
</th>

</tr>

</thead>

<tbody>

@foreach($categorySummary as $category=>$row)

<tr>

<td style="padding-left:18px;">

<strong>{{ $category }}</strong>

</td>

<td style="text-align:center;">

{{ $row['count'] }}

</td>

<td style="text-align:right;padding-right:18px;font-weight:bold;color:#dc2626;">

₦{{ number_format($row['amount']) }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

{{-- Report Actions --}}

<x-report-actions
    title="Expense Report"
    :exportRoute="route('reports.expenses.export.csv')" />

@endsection
