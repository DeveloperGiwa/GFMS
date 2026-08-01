```blade
@extends('layouts.app')

@section('content')

<style>

.sales-header{
    background:#fff;
    padding:25px 30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.sales-header h2{
    margin:0;
    font-size:30px;
}

.sales-header p{
    margin-top:8px;
    color:#64748b;
}

.summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.summary-card{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.25s;
}

.summary-card:hover{
    transform:translateY(-3px);
}

.summary-card h4{
    margin:0;
    font-size:14px;
    color:#64748b;
}

.summary-card .value{
    margin-top:18px;
    font-size:30px;
    font-weight:bold;
}

.summary-card small{
    display:block;
    margin-top:12px;
    color:#94a3b8;
}

.form-card{
    background:#fff;
    padding:28px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-group input,
.form-group select,
.form-group textarea{

    width:100%;
    padding:12px 14px;
    border:1px solid #dbe3ec;
    border-radius:10px;
    font-size:14px;

}

.form-group textarea{
    resize:vertical;
    min-height:90px;
}

.total-box{

    margin-top:25px;

    background:#eff6ff;

    border-left:5px solid #2563eb;

    border-radius:12px;

    padding:18px;

}

.total-box h3{

    margin:0;
    color:#2563eb;

}

.total-amount{

    font-size:36px;
    font-weight:bold;
    margin-top:10px;

}

.save-btn{

    margin-top:25px;

    background:#2563eb;
    color:#fff;

    border:none;

    padding:14px 30px;

    border-radius:10px;

    cursor:pointer;

    font-size:15px;

    font-weight:600;

}

.save-btn:hover{

    background:#1d4ed8;

}

.alert-success{

    background:#dcfce7;

    color:#166534;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;

}

.alert-error{

    background:#fee2e2;

    color:#991b1b;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;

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
.form-grid input[type="date"]{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:10px;
    background:#fff;
    font-size:14px;
}

.form-grid label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#475569;
}


</style>

<div class="sales-header">

    <h2>🛒 Sales Management</h2>

    <p>
        Record sales and analyze revenue performance.
    </p>

</div>


<div class="summary-grid">

    <div class="summary-card">

        <h4>📦 Bags Sold Today</h4>

        <div class="value">

            {{ number_format($salesToday) }}

        </div>

        <small>Today's quantity sold</small>

    </div>

    <div class="summary-card">

        <h4>💰 Revenue Today</h4>

        <div class="value">

            ₦{{ number_format($revenueToday,2) }}

        </div>

        <small class="trend" style="color:#22c55e;">{{ number_format($salesToday) }} bags sold today</small>

    </div>

    <div class="summary-card">

        <h4>👥 Customers Today</h4>

        <div class="value">

            {{ $customersToday }}

        </div>

        <small>Unique buyers today</small>

    </div>

    <div class="summary-card">

        <h4>📦 This Month</h4>

        <div class="value">

            {{ number_format($salesMonth) }}

        </div>

        <small>Bags sold this month</small>

    </div>

    <div class="summary-card">

        <h4>💰 Monthly Revenue</h4>

        <div class="value">

            ₦{{ number_format($revenueMonth,2) }}

        </div>

        <small class="trend" style="color:#22c55e;">{{ number_format($salesMonth) }} bags sold this month</small>

    </div>

    <div class="summary-card">

        <h4>💵 Average Price</h4>

        <div class="value">

            ₦{{ number_format($averagePrice,2) }}

        </div>

        <small>Average selling price per bag</small>

    </div>

</div>

<div class="form-card">

<h3 style="margin-bottom:25px;">
📝 Record New Sale
</h3>

<form method="POST" action="/sales">

@csrf

<div class="form-grid">

<div class="form-group">

<label>Sale Date</label>

<input
type="date"
name="sales_date"
required
value="{{ now()->toDateString() }}">

</div>

<div class="form-group">

<label>Product</label>

<select
name="product_id"
id="productSelect"
required>

@foreach($products as $product)

<option
value="{{ $product->id }}"
data-price="{{ $product->selling_price }}">

{{ $product->name }}

</option>

@endforeach

</select>

</div>

<div class="form-group">

<label>Customer</label>

<input
type="text"
name="customer_name"
placeholder="Customer name (optional)">

</div>

<div class="form-group">

<label>Bags Sold</label>

<input
type="number"
id="bags"
name="bags_sold"
min="1"
required>

</div>

<div class="form-group">

<label>Price Per Bag</label>

<input
type="number"
step="0.01"
id="price"
name="price_per_bag"
required>

</div>

<div class="form-group">

<label>Payment Method</label>

<select name="payment_method">

<option>Cash</option>
<option>Transfer</option>
<option>POS</option>
<option>Credit</option>

</select>

</div>

<div class="form-group" style="grid-column:1/-1;">

<label>Notes</label>

<textarea
name="notes"
placeholder="Optional remarks..."></textarea>

</div>

</div>

<div class="total-box">

<h3>Estimated Sale Value</h3>

<div
class="total-amount"
id="saleTotal">

₦0.00

</div>

</div>

<button class="save-btn">

💾 Record Sale

</button>

</form>

</div>

<div class="form-card" style="margin-bottom:25px;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:20px;">

        <div>

            <h3 style="margin:0;">📅 Sales Period</h3>

            <small style="color:#64748b;">
                Filter sales by financial period
            </small>

        </div>

    </div>

    <form method="GET" action="/sales">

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
                name="period"
                value="{{ $value }}"
                class="filter-btn {{ $filter==$value ? 'active-filter' : '' }}">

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
                    name="period"
                    value="custom"
                    class="save-btn"
                    style="margin:0;width:100%;">

                    Confirm

                </button>

                <a href="/sales"
                   style="
                    width:100%;
                    text-align:center;
                    background:#ef4444;
                    color:#fff;
                    padding:14px;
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

Showing sales for

<strong>

{{ ucwords(str_replace('_',' ',$filter)) }}

</strong>

</div>

@endif

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-error">
    {{ session('error') }}
</div>
@endif


<style>

.table-card{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.table-card h3{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
    padding:14px;
    text-align:left;
}

td{
    padding:14px;
    border-bottom:1px solid #edf2f7;
}

tr:nth-child(even){
    background:#f8fafc;
}

.badge{

    display:inline-block;

    padding:6px 12px;

    border-radius:30px;

    font-size:12px;

    font-weight:600;

}

.badge-product{

    background:#dbeafe;

    color:#2563eb;

}

.badge-cash{

    background:#dcfce7;

    color:#166534;

}

.badge-transfer{

    background:#ede9fe;

    color:#6d28d9;

}

.badge-pos{

    background:#fef3c7;

    color:#92400e;

}

.badge-credit{

    background:#fee2e2;

    color:#991b1b;

}

.amount{

    font-weight:bold;

    color:#16a34a;

}

.invoice{

    font-weight:600;

    color:#2563eb;

}

.empty{

    text-align:center;

    padding:35px;

    color:#64748b;

}

</style>

<div class="table-card">

<h3>
📋 Sales History
</h3>

<table>

<thead>

<tr>

<th>Date</th>

<th>Invoice</th>

<th>Customer</th>

<th>Product</th>

<th>Bags</th>

<th>Price/Bag</th>

<th>Total</th>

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

<span class="invoice">

{{ $sale->invoice_no }}

</span>

</td>

<td>

{{ $sale->customer_name ?: 'Walk-in Customer' }}

</td>

<td>

<span class="badge badge-product">

{{ optional($sale->product)->name }}

</span>

</td>

<td>

<strong>

{{ number_format($sale->bags_sold) }}

</strong>

</td>

<td>

₦{{ number_format($sale->price_per_bag,2) }}

</td>

<td class="amount">

₦{{ number_format($sale->total_amount,2) }}

</td>

<td>

@php

$paymentClass = match($sale->payment_method){

'Cash'=>'badge-cash',

'Transfer'=>'badge-transfer',

'POS'=>'badge-pos',

default=>'badge-credit'

};

@endphp

<span class="badge {{ $paymentClass }}">

{{ $sale->payment_method }}

</span>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="empty">

No sales recorded yet.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="table-card" style="margin-top:25px;">

<h3>
📦 Product Sales Summary
</h3>

<table>

<thead>

<tr>

<th>Product</th>

<th>Bags Sold</th>

<th>Revenue</th>

</tr>

</thead>

<tbody>

@forelse($productSummary as $summary)

<tr>

<td>

{{ $summary['product'] }}

</td>

<td>

<strong>

{{ number_format($summary['bags']) }}

</strong>

</td>

<td>

<strong style="color:#16a34a;">

₦{{ number_format($summary['revenue'],2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="3" style="text-align:center;padding:25px;">

No product sales found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="table-card" style="margin-top:25px;">

<h3>
👥 Customer Sales Summary
</h3>

<table>

<thead>

<tr>

<th>Customer</th>

<th>Bags</th>

<th>Revenue</th>

</tr>

</thead>

<tbody>

@forelse($customerSummary as $customer=>$summary)

<tr>

<td>

{{ $customer ?: 'Walk-in Customer' }}

</td>

<td>

<strong>

{{ number_format($summary['bags']) }}

</strong>

</td>

<td>

<strong style="color:#16a34a;">

₦{{ number_format($summary['revenue'],2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="3" style="text-align:center;padding:25px;">

No customer sales found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<script>

const product = document.getElementById('productSelect');

const bags = document.getElementById('bags');

const price = document.getElementById('price');

const total = document.getElementById('saleTotal');

function calculateSale(){

    let qty = parseFloat(bags.value) || 0;

    let p = parseFloat(price.value) || 0;

    let value = qty * p;

    total.innerHTML = '₦' + value.toLocaleString(undefined,{
        minimumFractionDigits:2,
        maximumFractionDigits:2
    });

}

function loadProductPrice(){

    const selected = product.options[product.selectedIndex];

    price.value = selected.dataset.price;

    calculateSale();

}

product.addEventListener('change', loadProductPrice);

bags.addEventListener('input', calculateSale);

price.addEventListener('input', calculateSale);

window.onload = loadProductPrice;

</script>


@endsection
