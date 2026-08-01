```blade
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
    margin-top:20px;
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

.active-filter{
    background:#2563eb !important;
    color:white !important;
}

.form-card button{
    margin-top:0;
    padding:10px 18px;
}

.form-card button:hover{
    transform:translateY(-1px);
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

</style>

<h2 style="margin-bottom:25px;">
💸 Expense Management
</h2>

<div class="summary-grid">

    <div class="summary-card">
        <h4>💰 Total Expenses</h4>
        <div class="value">
            ₦{{ number_format($total,2) }}
        </div>
    </div>

    <div class="summary-card">
        <h4>📅 Today</h4>
        <div class="value">
            ₦{{ number_format($today,2) }}
        </div>
    </div>

    <div class="summary-card">
        <h4>🗓 This Month</h4>
        <div class="value">
            ₦{{ number_format($month,2) }}
        </div>
    </div>

    <div class="summary-card">
        <h4>📈 This Year</h4>
        <div class="value">
            ₦{{ number_format($year,2) }}
        </div>
    </div>

</div>



<div class="form-card">

<h3>Add New Expense</h3>

<form method="POST" action="/expenses">

@csrf

<div class="form-grid">

<input type="date" name="expense_date" required>

<select name="expense_category_id" id="categorySelect" required>

@foreach($categories as $cat)

<option value="{{ $cat->id }}" data-type="{{ $cat->type }}">

{{ $cat->name }}

</option>

@endforeach

</select>

<select name="product_id" id="productSelect">

    <option value="">
        Factory General
    </option>

    @foreach($products as $product)

        <option value="{{ $product->id }}">

            {{ $product->name }}

        </option>

    @endforeach

</select>

<input
type="text"
name="description"
placeholder="Description">

<input
type="number"
step="0.01"
name="amount"
placeholder="Amount"
required>

<select name="payment_method">

<option>Cash</option>

<option>Bank Transfer</option>

<option>POS</option>

</select>

</div>
<div style="margin-top: 15px">
<button>

➕ Save Expense

</button>
</div>
</form>

</div>

<div class="form-card" style="margin-bottom:25px;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:20px;">

        <div>
            <h3 style="margin:0;">📅 Financial Period</h3>
            <small style="color:#64748b;">
                Filter expense analysis by period
            </small>
        </div>

    </div>

    <form method="GET" action="/expenses">
        <input type="hidden" name="period" value="custom">

        <div class="filter-buttons">

            @php
                $periods = [
                    'today'=>'Today',
                    'yesterday'=>'Yesterday',
                    'this_week'=>'This Week',
                    'last_week'=>'Last Week',
                    'this_month'=>'This Month',
                    'last_month'=>'Last Month',
                    'this_year'=>'This Year',
                ];
            @endphp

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
                    style="
                        flex:1;
                        height:44px;
                        margin-top:0;
                        padding:0;
                        border-radius:8px;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                    ">

                    Confirm

                </button>

                <a href="/expenses"
                   style="
                        width:120px;
                        height:44px;
                        background:#e2e8f0;
                        color:#334155;
                        text-decoration:none;
                        border-radius:8px;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        font-weight:600;
                        box-sizing:border-box;
                   ">

                    Reset

                </a>

            </div>
        </div>

    </form>

</div>

@if($filter)

<div style="
margin-top:20px;
margin-bottom:20px;
padding:12px;
background:#eff6ff;
border-left:4px solid #2563eb;
border-radius:8px;
">

Showing data for

<strong>

{{ ucwords(str_replace('_',' ',$filter)) }}

</strong>

</div>

@endif

<div class="table-card">

<h3 style="margin-bottom:20px;">

Expense History

</h3>

<table>

<thead>

<tr>

<th>Date</th>

<th>Category</th>

<th>Product</th>

<th>Description</th>

<th>Payment</th>

<th>Amount</th>

</tr>

</thead>

<tbody>

@forelse($expenses as $exp)

<tr>

<td>

{{ $exp->expense_date }}

</td>

<td>

<span class="badge">
    {{ optional($exp->category)->name ?? 'Uncategorized' }}
</span>

</td>

<td>

    @if($exp->product)

        {{ $exp->product->name }}

    @else

        @if(optional($exp->category)->type == 'production')

            Shared Production Cost

        @else

            Factory General

        @endif

    @endif

</td>

<td>

{{ $exp->description }}

</td>

<td>

{{ $exp->payment_method }}

</td>

<td>

<strong>

₦{{ number_format($exp->amount,2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="5" style="text-align:center;color:#777;">

No expenses recorded.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="table-card">

<h3 style="margin-bottom:20px;">
📊 Expense by Category
</h3>

<table>

<thead>

<tr>

<th>Category</th>

<th>Total Amount</th>

</tr>

</thead>

<tbody>

@foreach($categoryTotals as $category)

<tr>

<td>

{{ $category->name }}

</td>

<td>

<strong>

₦{{ number_format($category->total,2) }}

</strong>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
@if(session('success'))

<div style="background:#dcfce7;padding:15px;border-radius:10px;margin-bottom:20px;color:#166534;">

{{ session('success') }}

</div>

@endif

<script>

document.addEventListener('DOMContentLoaded', function(){

    const category = document.getElementById('categorySelect');

    const product = document.getElementById('productSelect');

    function updateProductLabel(){

        const selected = category.options[category.selectedIndex];

        const type = selected.dataset.type.toLowerCase();

        if(type === 'production'){

            product.options[0].text = 'Shared Production Cost';

        }else{

            product.options[0].text = 'Factory General';

        }
    }

    updateProductLabel();

    category.addEventListener('change', updateProductLabel);

});

</script>

@endsection
```
