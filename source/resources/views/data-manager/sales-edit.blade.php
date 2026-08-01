@extends('layouts.app')

@section('content')

<style>

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h2{
    margin:0;
}

.back-btn{
    background:#64748b;
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
}

.back-btn:hover{
    background:#475569;
}

.form-card{
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
    color:#475569;
}

.form-group input,
.form-group select{
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:8px;
}

.button-area{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.save-btn{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 22px;
    border-radius:8px;
    cursor:pointer;
}

.save-btn:hover{
    background:#1d4ed8;
}

.cancel-btn{
    background:#ef4444;
    color:white;
    text-decoration:none;
    padding:12px 22px;
    border-radius:8px;
}

.cancel-btn:hover{
    background:#dc2626;
}

</style>

<div class="page-header">

    <h2>✏ Edit Sale</h2>

    <a href="{{ route('data-manager.sales') }}" class="back-btn">

        ← Back

    </a>

</div>

<div class="form-card">

<form
method="POST"
action="{{ route('data-manager.sales.update',$sale) }}">

@csrf
@method('PUT')

<div class="form-grid">

<div class="form-group">

<label>Sales Date</label>

<input
type="date"
name="sales_date"
value="{{ $sale->sales_date }}"
required>

</div>

<div class="form-group">

<label>Product</label>

<select
name="product_id"
required>

@foreach($products as $product)

<option
value="{{ $product->id }}"
{{ $sale->product_id==$product->id ? 'selected' : '' }}>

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
value="{{ $sale->customer_name }}">

</div>

<div class="form-group">

<label>Quantity Sold</label>

<input
type="number"
name="bags_sold"
value="{{ $sale->bags_sold }}"
required>

</div>

<div class="form-group">

<label>Price Per Unit</label>

<input
type="number"
step="0.01"
name="price_per_bag"
value="{{ $sale->price_per_bag }}"
required>

</div>

</div>

<div class="button-area">

<button class="save-btn">

💾 Update Sale

</button>

<a
href="{{ route('data-manager.sales') }}"
class="cancel-btn">

Cancel

</a>

</div>

</form>

</div>

@endsection
