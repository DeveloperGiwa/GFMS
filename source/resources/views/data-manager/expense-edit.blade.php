@extends('layouts.app')

@section('content')

<style>

.form-card{
    max-width:700px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.form-card h2{
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#374151;
}

.form-control{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:8px;
}

textarea.form-control{
    min-height:120px;
}

.btn{
    padding:12px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:#fff;
    text-decoration:none;
    display:inline-block;
}

.btn-primary{
    background:#2563eb;
}

.btn-secondary{
    background:#6b7280;
}

</style>

<div class="form-card">

<h2>💸 Edit Expense</h2>

<form method="POST"
action="{{ route('data-manager.expenses.update',$expense) }}">

@csrf
@method('PUT')

<div class="form-group">

<label>Date</label>

<input
type="date"
name="expense_date"
class="form-control"
value="{{ old('expense_date',$expense->expense_date) }}"
required>

</div>

<div class="form-group">

<label>Expense Category</label>

<select
name="expense_category_id"
class="form-control"
required>

@foreach($categories as $category)

<option
value="{{ $category->id }}"
{{ $expense->expense_category_id == $category->id ? 'selected' : '' }}>

{{ $category->name }}

</option>

@endforeach

</select>

</div>

<div class="form-group">

<label>Amount</label>

<input
type="number"
step="0.01"
name="amount"
class="form-control"
value="{{ old('amount',$expense->amount) }}"
required>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
class="form-control">{{ old('description',$expense->description) }}</textarea>

</div>

<button class="btn btn-primary">

💾 Update Expense

</button>

<a
href="{{ route('data-manager.expenses') }}"
class="btn btn-secondary">

← Back

</a>

</form>

</div>

@endsection
