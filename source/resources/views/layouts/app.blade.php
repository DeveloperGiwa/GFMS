<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GFMS - Geewa Factory Control System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:#f8fafc;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0f172a;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            padding: 25px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            color: #38bdf8;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #e2e8f0;
            text-decoration: none;
            padding: 10px 14px;
            margin: 6px 0;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #2563eb;
            color: white;
        }
         .sidebar h4{
            font-size:12px;
            letter-spacing:1px;
            margin-bottom:8px;
        }
        .main {
            margin-left: 270px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
       <h2>GFMS</h2>

<p style="color:#94a3b8;font-size:12px;margin-top:-10px;">
    Geewa Factory Management System
</p>

<hr style="border-color:#334155; margin:20px 0;">

<h4 style="color:#94a3b8;">DASHBOARD</h4>

<a href="/">🏠 Dashboard</a>

<h4 style="color:#94a3b8; margin-top:25px;">OPERATIONS</h4>

<a href="/production">🏭 Production</a>
<a href="/sales">🛒 Sales</a>
<a href="/stock">📦 Inventory</a>

<h4 style="color:#94a3b8; margin-top:25px;">FINANCE</h4>

<a href="/finance/expenses">💰 Expenses</a>
<a href="#">📈 Profit & Loss</a>

<h4 style="color:#94a3b8; margin-top:25px;">REPORTS</h4>

<a href="#">📊 Reports</a>

<h4 style="color:#94a3b8; margin-top:25px;">SETTINGS</h4>

<a href="#">⚙ Products</a>
<a href="#">🏷 Expense Categories</a>
    </div>

    <div class="main">

        <div class="topbar">
           <h2>GFMS Factory Control System</h2>
        </div>

        @yield('content')

    </div>

</body>
</html>
