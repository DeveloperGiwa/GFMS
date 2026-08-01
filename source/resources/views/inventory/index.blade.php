@extends('layouts.app')

@section('content')

<style>

.summary-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:25px;
}

.summary-card{
background:#fff;
padding:20px;
border-radius:16px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.summary-card h4{
margin:0;
font-size:14px;
color:#64748b;
}

.summary-card .value{
margin-top:15px;
font-size:28px;
font-weight:bold;
}

.table-card{
background:#fff;
padding:25px;
border-radius:16px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2563eb;
color:#fff;
}

th,td{
padding:12px;
border:1px solid #eee;
text-align:left;
}

tr:nth-child(even){
background:#f8fafc;
}

.badge{
padding:6px 12px;
border-radius:30px;
font-size:12px;
display:inline-block;
}

.good{
background:#dcfce7;
color:#166534;
}

.low{
background:#fee2e2;
color:#b91c1c;
}

</style>

<h2 style="margin-bottom:25px;">
📦 Inventory
</h2>

<div class="summary-grid">

<div class="summary-card">
<h4>Total Products</h4>
<div class="value">{{ $totalProducts }}</div>
</div>

<div class="summary-card">
<h4>Total Stock</h4>
<div class="value">{{ number_format($totalStock) }}</div>
</div>

<div class="summary-card">
<h4>Active Products</h4>
<div class="value">{{ $activeProducts }}</div>
</div>

<div class="summary-card">
<h4>Low Stock</h4>
<div class="value">{{ $lowStock }}</div>
</div>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">
Inventory Summary
</h3>

<table>

<thead>

<tr>

<th>Product</th>

<th>Current Stock</th>

<th>Unit</th>

<th>Default Price</th>

<th>Stock Value</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($items as $item)

<tr>

<td>{{ $item->product->name }}</td>

<td>{{ number_format($item->current_stock) }}</td>

<td>{{ $item->product->unit }}</td>

<td>₦{{ number_format($item->product->selling_price,2) }}</td>

<td>

₦{{ number_format($item->current_stock * $item->product->selling_price,2) }}

</td>

<td>

@if($item->current_stock <= $item->minimum_stock)

<span class="badge low">

⚠ Low Stock

</span>

@else

<span class="badge good">

✅ In Stock

</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection
