@extends('layouts.app')

@section('content')

<style>

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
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

.form-group input,
.form-group select{
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:10px;
}

.form-group input:focus,
.form-group select:focus{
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

.btn-back{
    background:#e5e7eb;
    color:#111827;
    padding:12px 24px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

</style>

<div class="page-header">

<h2>

✏️ Edit Expense Category

</h2>

</div>

<div class="form-card">

<form method="POST"
action="{{ route('expense-categories.update',$expenseCategory) }}">

@csrf
@method('PUT')

<div class="form-grid">

<div class="form-group">

<label>

Category Name

</label>

<input
type="text"
name="name"
value="{{ old('name',$expenseCategory->name) }}"
required>

</div>

<div class="form-group">

<label>

Category Type

</label>

<select name="type">

<option
value="production"
{{ $expenseCategory->type=='production' ? 'selected' : '' }}>

Production

</option>

<option
value="monthly"
{{ $expenseCategory->type=='monthly' ? 'selected' : '' }}>

Monthly

</option>

</select>

</div>

</div>

<div class="action-buttons">

<button
type="submit"
class="btn-save">

💾 Update Category

</button>

<a
href="{{ route('expense-categories.index') }}"
class="btn-back">

← Back

</a>

</div>

</form>

</div>

@endsection
