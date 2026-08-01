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
    color:#64748b;
    font-size:14px;
}

.summary-card .value{
    margin-top:15px;
    font-size:28px;
    font-weight:bold;
}

.form-card,
.table-card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.form-grid input,
.form-grid select{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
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
    border:1px solid #eee;
    text-align:left;
}

tr:nth-child(even){
    background:#f8fafc;
}

.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:30px;
    background:#dbeafe;
    color:#2563eb;
    font-size:12px;
}

.action-btn{
    display:inline-block;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    margin-right:5px;
}

.edit{
    background:#facc15;
    color:#000;
}

</style>

<h2 style="margin-bottom:25px;">
🏷 Expense Categories
</h2>

<div class="summary-grid">

    <div class="summary-card">
        <h4>Total Categories</h4>
        <div class="value">{{ $total }}</div>
    </div>

    <div class="summary-card">
        <h4>🏭 Production</h4>
        <div class="value">{{ $production }}</div>
    </div>

    <div class="summary-card">
        <h4>💸 Monthly</h4>
        <div class="value">{{ $monthly }}</div>
    </div>

    <div class="summary-card">
        <h4>✅ Active</h4>
        <div class="value">{{ $active }}</div>
    </div>

</div>

@if(session('success'))

<div style="
background:#dcfce7;
padding:15px;
border-radius:10px;
margin-bottom:20px;
color:#166534;
">

{{ session('success') }}

</div>

@endif

<div class="form-card">

<h3 style="margin-bottom:20px;">
Add New Category
</h3>

<form method="POST" action="{{ route('expense-categories.store') }}">

@csrf

<div class="form-grid">

<input
type="text"
name="name"
placeholder="Category Name"
required>

<select name="type" required>

<option value="production">

Production

</option>

<option value="monthly">

Monthly

</option>

</select>

</div>

<div style="margin-top:20px;">

<button>

➕ Save Category

</button>

</div>

</form>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">

Expense Categories

</h3>

<table>

<thead>

<tr>

<th>Name</th>

<th>Type</th>

<th>Status</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

@forelse($categories as $category)

<tr>

<td>

{{ $category->name }}

</td>

<td>

{{ ucfirst($category->type) }}

</td>

<td>

@if($category->active)

<span class="badge">

🟢 Active

</span>

@else

<span
class="badge"
style="
background:#fee2e2;
color:#dc2626;
">

🔴 Inactive

</span>

@endif

</td>

<td>

<a
href="{{ route('expense-categories.edit',$category) }}"
class="action-btn edit">

✏ Edit

</a>

<form
action="{{ route('expense-categories.toggle',$category) }}"
method="POST"
style="display:inline;">

@csrf
@method('PATCH')

<button
type="submit"
style="
background:{{ $category->active ? '#ef4444' : '#22c55e' }};
padding:8px 12px;
font-size:13px;
">

{{ $category->active ? 'Deactivate' : 'Activate' }}

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="4"
style="
text-align:center;
padding:30px;
color:#64748b;
">

No expense categories found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection
