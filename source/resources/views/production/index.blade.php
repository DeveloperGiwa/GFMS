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
    color:#64748b;
    margin-top:8px;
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
    margin-bottom:20px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.form-grid input,
.form-grid select,
.form-grid textarea{

    width:100%;
    padding:12px 14px;
    border:1px solid #d1d5db;
    border-radius:10px;
    font-size:14px;

}

textarea{
    resize:vertical;
    min-height:90px;
}

.btn-primary{

    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 22px;
    border-radius:10px;
    cursor:pointer;
    font-size:15px;

}

.btn-primary:hover{
    background:#1d4ed8;
}

.filter-grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px;
    align-items:end;

}

.filter-card{
    margin-bottom:25px;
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
    transition:.25s;
    cursor:pointer;
}

.filter-btn:hover{
    background:#2563eb;
    color:white;
}

.active-filter{
    background:#2563eb !important;
    color:white !important;
    box-shadow:0 4px 12px rgba(37,99,235,.25);
}

.form-grid label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#475569;
}

</style>

<div class="page-header">

    <h2>🏭 Production Management</h2>

    <p>
        Record daily production and monitor factory output.
    </p>

</div>

{{-- KPI CARDS --}}

<div class="cards">

    <div class="card">

        <h3>🏭 Today's Production</h3>

        <div class="card-value">

            {{ number_format($todayProduction) }}

        </div>

        <div style="height:4px;background:#38bdf8;border-radius:10px;"></div>

    </div>

    <div class="card">

        <h3>📅 This Month</h3>

        <div class="card-value">

            {{ number_format($monthProduction) }}

        </div>

        <div style="height:4px;background:#22c55e;border-radius:10px;"></div>

    </div>

    <div class="card">

        <h3>📦 Products Produced</h3>

        <div class="card-value">

            {{ number_format($productsProduced) }}

        </div>

        <div style="height:4px;background:#8b5cf6;border-radius:10px;"></div>

    </div>

    <div class="card">

        <h3>📈 Current Stock</h3>

        <div class="card-value">

            {{ number_format($stock) }}

        </div>

        <div style="height:4px;background:#f59e0b;border-radius:10px;"></div>

    </div>

</div>

{{-- RECORD PRODUCTION --}}

<div class="section-card">

<h3>➕ Record Production</h3>

<form method="POST" action="/production">

@csrf

<div class="form-grid">

<div>

<label>Production Date</label>

<input
type="date"
name="production_date"
value="{{ date('Y-m-d') }}"
required>

</div>

<div>

<label>Product</label>

<select name="product_id" required>

<option value="">Select Product</option>

@foreach($products as $product)

<option value="{{ $product->id }}">

{{ $product->name }} ({{ $product->unit }})

</option>

@endforeach

</select>

</div>

<div>

<label>Quantity Produced</label>

<input
type="number"
name="quantity"
min="1"
required>

</div>

<div style="grid-column:1/-1;">

<label>Notes</label>

<textarea
name="notes"
placeholder="Optional production notes..."></textarea>

</div>

</div>

<br>

<button class="btn-primary">

💾 Save Production

</button>

</form>

</div>

{{-- FILTER --}}
{{-- FILTER --}}

<div class="section-card" style="margin-bottom:25px;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:20px;">

        <div>

            <h3 style="margin:0;">📅 Production Period</h3>

            <small style="color:#64748b;">
                Filter production records by period
            </small>

        </div>

    </div>

    <form method="GET" action="/production">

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
                class="filter-btn {{ ($filter ?? request('filter','this_month'))==$value ? 'active-filter' : '' }}">

                {{ $label }}

            </button>

            @endforeach

        </div>

        <hr style="margin:25px 0;border:none;border-top:1px solid #eee;">

        <div class="form-grid">

            <div>

                <label><strong>From</strong></label>

                <input
                    type="date"
                    name="from"
                    value="{{ request('from') }}">

            </div>

            <div>

                <label><strong>To</strong></label>

                <input
                    type="date"
                    name="to"
                    value="{{ request('to') }}">

            </div>

            <div style="display:flex;align-items:end;gap:10px;">

                <button
                    type="submit"
                    name="filter"
                    value="custom"
                    class="btn-primary"
                    style="width:100%;">

                    Confirm

                </button>

                <a href="/production"
                   style="
                    width:100%;
                    text-align:center;
                    background:#ef4444;
                    color:#fff;
                    padding:12px;
                    border-radius:10px;
                    text-decoration:none;
                    font-weight:600;
                   ">

                    Reset

                </a>

            </div>

        </div>

    </form>

</div>

@if($filter)

<div style="
margin-bottom:25px;
padding:14px;
background:#eff6ff;
border-left:5px solid #2563eb;
border-radius:10px;
">

Showing production for

<strong>

{{ ucwords(str_replace('_',' ',$filter)) }}

</strong>

</div>

@endif


{{-- PRODUCTION HISTORY --}}

<div class="section-card">

    <h3>📋 Production History</h3>

    <div style="overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead>

                <tr style="background:#f8fafc;">

                    <th style="padding:14px; text-align:left;">Date</th>
                    <th style="padding:14px; text-align:left;">Product</th>
                    <th style="padding:14px; text-align:right;">Quantity</th>
                    <th style="padding:14px; text-align:left;">Notes</th>

                </tr>

            </thead>

            <tbody>

            @forelse($productions as $production)

                <tr style="border-top:1px solid #e5e7eb;">

                    <td style="padding:14px;">
                        {{ \Carbon\Carbon::parse($production->production_date)->format('d M Y') }}
                    </td>

                    <td style="padding:14px;">

                        {{ $production->product->name ?? '-' }}

                    </td>

                    <td style="padding:14px; text-align:right; font-weight:bold; color:#2563eb;">

                        {{ number_format($production->quantity) }}

                        {{ $production->product->unit ?? '' }}

                    </td>

                    <td style="padding:14px; color:#64748b;">

                        {{ $production->notes ?: '-' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        style="padding:30px;text-align:center;color:#94a3b8;">

                        No production records found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- PRODUCTION SUMMARY --}}

<div class="section-card">

    <h3>📦 Production Summary by Product</h3>

    <div style="overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead>

                <tr style="background:#f8fafc;">

                    <th style="padding:14px; text-align:left;">
                        Product
                    </th>

                    <th style="padding:14px; text-align:right;">
                        Total Produced
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($summary as $item)

                <tr style="border-top:1px solid #e5e7eb;">

                    <td style="padding:14px;">

                        {{ $item->product->name ?? '-' }}

                    </td>

                    <td style="padding:14px; text-align:right; font-weight:bold; color:#16a34a;">

                        {{ number_format($item->total) }}

                        {{ $item->product->unit ?? '' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="2"
                        style="padding:30px;text-align:center;color:#94a3b8;">

                        No production summary available.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

