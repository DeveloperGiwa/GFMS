@extends('layouts.app')

@section('content')

<style>

.page-title{
    margin-bottom:25px;
}

.manager-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.manager-card{

    background:#fff;

    padding:30px;

    border-radius:18px;

    box-shadow:0 8px 25px rgba(0,0,0,.08);

    transition:.25s;
}

.manager-card:hover{

    transform:translateY(-4px);

    box-shadow:0 12px 30px rgba(0,0,0,.12);

}

.manager-card h3{

    margin-bottom:12px;

    font-size:22px;

}

.manager-card p{

    color:#64748b;

    margin-bottom:25px;

    line-height:1.6;

}

.open-btn{

    display:inline-block;

    padding:12px 20px;

    background:#2563eb;

    color:white;

    border-radius:8px;

    text-decoration:none;

    font-weight:600;

}

.open-btn:hover{

    background:#1d4ed8;

}

</style>

<h2 class="page-title">

🗂 Data Manager

</h2>

<div class="manager-grid">

<div class="manager-card">

<h3>

🏭 Production Records

</h3>

<p>

Edit or delete production records.
Inventory will automatically recalculate after every change.

</p>

<a href="{{ route('data-manager.production') }}" class="open-btn">
Open
</a>

</div>

<div class="manager-card">

<h3>

🛒 Sales Records

</h3>

<p>

Edit or delete sales records.
Inventory will automatically update after every correction.

</p>

<a href="{{ route('data-manager.sales') }}" class="open-btn">

Open

</a>

</div>

<div class="manager-card">

<h3>

💸 Expense Records

</h3>

<p>

Edit or delete expense records.
Financial reports will automatically reflect the changes.

</p>

<a href="{{ route('data-manager.expenses') }}" class="open-btn">

Open

</a>

</div>

</div>

@endsection
