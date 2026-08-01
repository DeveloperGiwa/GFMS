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
font-size:14px;
color:#64748b;
}

.value{
font-size:32px;
font-weight:bold;
margin-top:18px;
}

.table-card{
background:#fff;
padding:25px;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
margin-bottom:25px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2563eb;
color:white;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

tr:nth-child(even){
background:#f8fafc;
}

.in{
color:#16a34a;
font-weight:bold;
}

.out{
color:#dc2626;
font-weight:bold;
}

.balance{
font-weight:bold;
color:#2563eb;
}

.badge{
padding:5px 10px;
border-radius:20px;
font-size:12px;
font-weight:600;
display:inline-block;
}

.production{
background:#dcfce7;
color:#166534;
}

.sale{
background:#fee2e2;
color:#991b1b;
}

</style>

<div class="page-header">

<h2>📦 Inventory Management</h2>

<p>

Monitor current inventory levels and every stock movement in one place.

</p>

</div>

<div class="cards">

<div class="card">

<h3>Current Stock</h3>

<div class="value">

{{ number_format($totalStock) }}

</div>

</div>

<div class="card">

<h3>Products</h3>

<div class="value">

{{ $totalProducts }}

</div>

</div>

<div class="card">

<h3>Low Stock</h3>

<div class="value">

{{ $lowStock }}

</div>

</div>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">

📦 Current Inventory

</h3>

<table>

<thead>

<tr>

<th>Product</th>

<th style="text-align:right;">

Current Stock

</th>

</tr>

</thead>

<tbody>

@forelse($products as $product)

<tr>

<td>

{{ $product->name }}

</td>

<td style="text-align:right;">

<strong>

{{ number_format($product->stock) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="2"
style="text-align:center;padding:25px;">

No products found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">

📑 Inventory Movement History

</h3>

<table>

<thead>

<tr>

<th>Date</th>

<th>Reference</th>

<th>Product</th>

<th>Movement</th>

<th style="text-align:right;">Qty In</th>

<th style="text-align:right;">Qty Out</th>

<th style="text-align:right;">Balance</th>

</tr>

</thead>

<tbody>

@forelse($movements as $movement)

<tr>

<td>

{{ $movement->created_at->format('d M Y H:i') }}

</td>

<td>

{{ $movement->reference }}

</td>

<td>

{{ $movement->product->name }}

</td>

<td>

@if($movement->type=='production')

<span class="badge production">

⬆ Production

</span>

@else

<span class="badge sale">

⬇ Sale

</span>

@endif

</td>

<td class="in" style="text-align:right;">

{{ number_format($movement->in_qty) }}

</td>

<td class="out" style="text-align:right;">

{{ number_format($movement->out_qty) }}

</td>

<td class="balance" style="text-align:right;">

{{ number_format($movement->balance) }}

</td>

</tr>

@empty

<tr>

<td colspan="7"
style="text-align:center;padding:30px;color:#64748b;">

No inventory movement found.

</td>

</tr>

@endforelse

</tbody>

</table>

<div style="margin-top:20px;">

{{ $movements->links() }}

</div>

</div>

@endsection
