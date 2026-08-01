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
    color:white;
    font-size:13px;
    margin-right:5px;
}

.edit{
    background:#0ea5e9;
}

.delete{
    background:#ef4444;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.back-btn{
    background:#64748b;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
}

.back-btn:hover{
    background:#475569;
}

.pagination{
    margin-top:25px;
}

.delete-btn{
    background:#ef4444;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
}

</style>

<div class="page-header">

    <h2>🛒 Sales Data Manager</h2>

    <a href="{{ route('data-manager.index') }}" class="back-btn">
        ← Back
    </a>

</div>

<div class="summary-grid">

    <div class="summary-card">
        <h4>Total Records</h4>
        <div class="value">{{ $records->total() }}</div>
    </div>

    <div class="summary-card">
        <h4>Total Quantity</h4>
        <div class="value">
            {{ number_format($records->sum('bags_sold')) }}
        </div>
    </div>

    <div class="summary-card">
        <h4>Total Revenue</h4>
        <div class="value">
            ₦{{ number_format($records->sum('total_amount'),2) }}
        </div>
    </div>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">
Sales Records
</h3>

<table>

<thead>

<tr>

<th>Date</th>
<th>Product</th>
<th>Customer</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

@forelse($records as $record)

<tr>

<td>{{ $record->sales_date }}</td>

<td>

<span class="badge">

{{ $record->product->name }}

</span>

</td>

<td>{{ $record->customer_name ?? 'Walk-in Customer' }}</td>

<td>{{ number_format($record->bags_sold) }}</td>

<td>₦{{ number_format($record->price_per_bag,2) }}</td>

<td><strong>₦{{ number_format($record->total_amount,2) }}</strong></td>

<td>

<a
href="{{ route('data-manager.sales.edit',$record) }}"
class="action-btn edit">

✏ Edit

</a>

<form
action="{{ route('data-manager.sales.destroy',$record) }}"
method="POST"
style="display:inline;"
onsubmit="return confirm('Delete this sale?')">

@csrf
@method('DELETE')

<button
type="submit"
class="delete-btn">

🗑 Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="7" style="text-align:center;padding:30px;color:#64748b;">

No sales records found.

</td>

</tr>

@endforelse

</tbody>

</table>

<div class="pagination">

{{ $records->links() }}

</div>

</div>

@endsection
