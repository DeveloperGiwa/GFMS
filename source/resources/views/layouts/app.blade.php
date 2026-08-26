```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFMS - Geewa Factory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Segoe UI,Arial,sans-serif;
            background:#f1f5f9;
        }

        /* Sidebar */

        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            overflow-y:auto;
            background:#0f172a;
            color:white;
            padding:25px;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
            color:#38bdf8;
        }

        .subtitle{
            color:#94a3b8;
            font-size:12px;
            margin-top:6px;
            margin-bottom:25px;
        }

        .section-title{
            color:#64748b;
            font-size:11px;
            letter-spacing:1px;
            margin:22px 0 10px;
            text-transform:uppercase;
        }


        .sidebar a:hover{

            background:#2563eb;
            color:white;

        }

        .sidebar a.active{
            background:#2563eb;
            color:#fff;
            border-radius:10px;
            font-weight:600;
        }

        .sidebar a{
            display:block;
            padding:12px 15px;
            border-radius:10px;
            color:#334155;
            text-decoration:none;
            transition:.25s;
        }

        .sidebar a:hover{
            background:#eff6ff;
            color:#2563eb;
        }
        .coming{

            opacity:.45;
            pointer-events:none;

        }

        /* Main */

        .main{

            margin-left:260px;
            padding:25px;

        }

        /* Top Bar */

        .topbar{

            background:white;

            border-radius:18px;

            padding:20px 25px;

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:25px;

            box-shadow:0 8px 25px rgba(0,0,0,.06);

        }

        .system-title{

            font-size:24px;

            font-weight:bold;

        }

        .system-sub{

            color:#64748b;

            font-size:13px;

            margin-top:4px;

        }

        .date{

            color:#64748b;

            font-size:14px;

        }

        @media(max-width:900px){

            .sidebar{

                width:220px;

            }

            .main{

                margin-left:220px;

            }

        }

        /* ===========================
   GFMS Filter Card
=========================== */

.filter-grid{

    display:grid;

    grid-template-columns:1fr 1fr 1fr auto;

    gap:20px;

    align-items:end;

    margin-top:20px;

}

.filter-grid label{

    display:block;

    margin-bottom:8px;

    font-weight:600;

    color:#475569;

    font-size:14px;

}

.form-control{

    width:100%;

    height:48px;

    padding:0 15px;

    border:1px solid #dbe4ee;

    border-radius:12px;

    font-size:15px;

    background:white;

    transition:.25s;

}

.form-control:focus{

    outline:none;

    border-color:#2563eb;

    box-shadow:0 0 0 3px rgba(37,99,235,.15);

}

.filter-btn{
    display:flex;
    align-items:end;
    justify-content:flex-end;
    align-self:end;
}

.btn-primary{

    width:190px;

    height:48px;

    border:none;

    border-radius:12px;

    background:#2563eb;

    color:white;

    font-size:15px;

    font-weight:600;

    cursor:pointer;

    transition:.25s;

}

.btn-primary:hover{

    background:#1d4ed8;

}

.gfms-card{

    background:#fff;

    border-radius:20px;

    padding:22px;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

    display:flex;

    flex-direction:column;

    justify-content:space-between;

    height:100%;

}

.gfms-card-header{

    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:16px;

}

.gfms-card-header h4{

    margin:0;
    font-size:17px;
    font-weight:700;

}

.gfms-row{

    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:12px;
    margin-bottom:8px;

}

.gfms-product{

    font-size:17px;
    font-weight:700;
    line-height:1.3;

    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
    white-space: nowrap;

}

.gfms-sub{

    color:#64748b;
    font-size:13px;
    margin-top:3px;
    line-height:1.35;

}

.gfms-value{

    min-width:95px;
    text-align:right;

    color:#2563eb;
    font-size:18px;
    font-weight:700;
    line-height:1.2;

}

.gfms-value small{

    display:block;
    font-size:12px;
    font-weight:500;
    color:#64748b;
    margin-top:2px;

}

.gfms-progress{

    height:8px;
    background:#e2e8f0;
    border-radius:999px;
    overflow:hidden;
    margin:10px 0 16px;

}

.gfms-progress-fill{

    height:100%;
    background:#2563eb;

}

.gfms-divider{

    border:none;
    border-top:1px solid #e5e7eb;
    margin:16px 0;

}

.gfms-footer{

    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;

}

.gfms-badge{

    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    color:#fff;

}

.gfms-badge.good{ background:#16a34a; }
.gfms-badge.normal{ background:#f59e0b; }
.gfms-badge.bad{ background:#dc2626; }

.gfms-money{
    cursor: help;
}

    </style>

</head>

<body>

<div class="sidebar">

    <div class="logo">
        GFMS
    </div>

    <div class="subtitle">
        Geewa Premium Table Water
    </div>

    <!-- Dashboard -->

    <div class="section-title">
        Dashboard
    </div>

    <a href="/"
       class="{{ request()->routeIs('home') || request()->path()=='/' ? 'active' : '' }}">
        🏠 Dashboard
    </a>

    <!-- Operations -->

    <div class="section-title">
        Operations
    </div>

    <a href="/production"
       class="{{ request()->is('production*') ? 'active' : '' }}">
        🏭 Production
    </a>

    <a href="/sales"
       class="{{ request()->is('sales*') ? 'active' : '' }}">
        🛒 Sales
    </a>

    <a href="{{ route('inventory.index') }}"
        class="{{ request()->is('inventory*') ? 'active' : '' }}">
        📦 Inventory
    </a>

    <a href="{{ route('inventory.history') }}"
        class="{{ request()->is('inventory/history') ? 'active' : '' }}">
        📑 Inventory History
    </a>
    <!-- Finance -->

    <div class="section-title">
        Finance
    </div>

    <a href="/expenses"
       class="{{ request()->is('expenses*') ? 'active' : '' }}">
        💸 Expenses
    </a>

    <a href="/expense-allocations"
       class="{{ request()->routeIs('expense-allocations.*') ? 'active' : '' }}">
        🧮 Expense Allocations
    </a>

    <a href="#" class="coming">
        📈 Profit & Loss
    </a>

    <a href="#" class="coming">
        💳 Cash Flow
    </a>

<!-- Reports -->

<div class="section-title">
    Reports
</div>

<a href="{{ route('reports.production') }}"
   class="{{ request()->routeIs('reports.production') ? 'active' : '' }}">
    📊 Production Report
</a>

<a href="{{ route('reports.sales') }}"
   class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">
    💰 Sales Report
</a>

<a href="{{ route('reports.expenses') }}"
   class="{{ request()->routeIs('reports.expenses') ? 'active' : '' }}">
    🏭 Expense Report
</a>

<a href="{{ route('reports.profit') }}"
   class="{{ request()->routeIs('reports.profit') ? 'active' : '' }}">
    📈 Profit Report
</a>

<a href="{{ route('reports.inventory') }}"
   class="{{ request()->routeIs('reports.inventory') ? 'active' : '' }}">
    📦 Inventory Report
</a>

<a href="{{ route('reports.executive') }}"
   class="{{ request()->routeIs('reports.executive') ? 'active' : '' }}">
    📋 Executive Report
</a>

    <!-- Master Data -->

    <div class="section-title">
        Master Data
    </div>

    <a href="/products"
       class="{{ request()->is('products*') ? 'active' : '' }}">
        📦 Products
    </a>

    <a href="{{ route('expense-categories.index') }}"
       class="{{ request()->is('expense-categories*') ? 'active' : '' }}">
        🏷 Expense Categories
    </a>

    <a href="#" class="coming">
        👥 Staff
    </a>

    <a href="#" class="coming">
        🚚 Suppliers
    </a>

    <!-- System -->

    <div class="section-title">
        System
    </div>

    <a href="{{ route('data-manager.index') }}"
        class="{{ request()->is('data-manager*') ? 'active' : '' }}">
        🗂 Data Manager
    </a>

</div>

<div class="main">

    <div class="topbar">

        <div>

            <div class="system-title">

                Geewa Factory Management System

            </div>

            <div class="system-sub">

                Premium Table Water ERP

            </div>

        </div>

        <div class="date">

            {{ now()->format('l, d F Y') }}

        </div>

    </div>

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
```
