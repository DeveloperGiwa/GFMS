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

.action-btn{
    display:inline-block;
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:13px;
}

.edit{
    background:#0ea5e9;
}

</style>

<h2 style="margin-bottom:25px;">
💸 Expense Records
</h2>

<div class="summary-grid">

    <div class="summary-card">
        <h4>Total Records</h4>
        <div class="value">{{ $records->total() }}</div>
    </div>

    <div class="summary-card">
        <h4>Total Expenses</h4>
        <div class="value">
            ₦{{ number_format($records->sum('amount'),2) }}
        </div>
    </div>

</div>

<div class="table-card">

<table>

<thead>

<tr>

<th>Date</th>

<th>Category</th>

<th>Amount</th>

<th>Description</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

@forelse($records as $record)

<tr>

<td>{{ $record->expense_date }}</td>

<td>{{ $record->category->name ?? '-' }}</td>

<td>
₦{{ number_format($record->amount,2) }}
</td>

<td>{{ $record->description }}</td>

<td>

<a
href="{{ route('data-manager.expenses.edit',$record) }}"
class="action-btn edit">

✏ Edit

</a>

<form
action="{{ route('data-manager.expenses.destroy',$record) }}"
method="POST"
style="display:inline;"
onsubmit="return confirm('Delete this expense?')">

@csrf
@method('DELETE')

<button
style="
background:#ef4444;
color:white;
border:none;
padding:8px 12px;
border-radius:6px;
cursor:pointer;">

🗑 Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5"
style="text-align:center;color:#64748b;">

No expense records found.

</td>

</tr>

@endforelse

</tbody>

</table>

<div style="margin-top:20px;">

{{ $records->links() }}

</div>

</div>

@endsection
