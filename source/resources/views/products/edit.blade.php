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
    margin-top:20px;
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

.form-group input{
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:10px;
    font-size:15px;
}

.form-group input:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
}

.action-buttons{
    display:flex;
    gap:15px;
    margin-top:30px;
}

.btn-save{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 24px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-save:hover{
    background:#1d4ed8;
}

.btn-cancel{
    background:#e5e7eb;
    color:#111827;
    padding:12px 24px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

.btn-cancel:hover{
    background:#d1d5db;
}

</style>

<div class="page-header">

    <h2>✏️ Edit Product</h2>

</div>

<div class="form-card">

<form method="POST" action="{{ route('products.update',$product) }}">

@csrf
@method('PUT')

<div class="form-grid">

<div class="form-group">

<label>Product Name</label>

<input
type="text"
name="name"
value="{{ old('name',$product->name) }}"
required>

</div>

<div class="form-group">

<label>Unit</label>

<input
type="text"
name="unit"
value="{{ old('unit',$product->unit) }}"
required>

</div>

<div class="form-group">

<label>Default Selling Price (₦)</label>

<input
type="number"
step="0.01"
name="selling_price"
value="{{ old('selling_price',$product->selling_price) }}"
required>

</div>

</div>

<div class="action-buttons">

<button
type="submit"
class="btn-save">

💾 Update Product

</button>

<a
href="{{ route('products.index') }}"
class="btn-cancel">

← Back

</a>

</div>

</form>

</div>

@endsection
