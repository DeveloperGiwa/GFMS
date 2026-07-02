<!DOCTYPE html>
<html>
<head>
    <title>Finance - Expenses</title>
</head>
<body>

<h2>Expenses</h2>

<h3>Total: ₦{{ $total }}</h3>
<h4>Today: ₦{{ $expenses->where('expense_date', now()->toDateString())->sum('amount') }}</h4>

<h4>This Month: ₦{{ $expenses->whereBetween(
    'expense_date',
    [now()->startOfMonth(), now()->endOfMonth()]
)->sum('amount') }}</h4>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/finance/expenses">
    @csrf

    <input type="date" name="expense_date" required>

    <select name="expense_category_id" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <input type="text" name="description" placeholder="Description">

    <input type="number" name="amount" placeholder="Amount" required>

    <select name="payment_method">
        <option>Cash</option>
        <option>Bank Transfer</option>
        <option>POS</option>
    </select>

    <button type="submit">Add Expense</button>
</form>

<hr>

<table border="1">
    <tr>
        <th>Date</th>
        <th>Category</th>
        <th>Description</th>
        <th>Amount</th>
        <th>Payment</th>
    </tr>

    @foreach($expenses as $exp)
    <tr>
        <td>{{ $exp->expense_date }}</td>
        <td>
    @if($exp->category)
        {{ $exp->category->name }}
    @else
        <span style="color:red;">Uncategorized</span>
    @endif
        </td>
        <td>{{ $exp->description }}</td>
        <td>{{ $exp->amount }}</td>
        <td>{{ $exp->payment_method }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
