<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GFMS - Geewa Factory Control System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #0f172a;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }

        .sidebar h2 {
            color: #38bdf8;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #1e293b;
        }

        .main {
            margin-left: 260px;
            padding: 20px;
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

        <a href="/">Dashboard</a>
        <a href="/production">Production</a>
        <a href="#">Inventory</a>
        <a href="/sales">Sales</a>
        <a href="#">Finance</a>
        <a href="#">Water Quality</a>
        <a href="#">Maintenance</a>
        <a href="#">Reports</a>
        <a href="#">Settings</a>
    </div>

    <div class="main">

        <div class="topbar">
            <h2>GFMS Factory Control System</h2>
        </div>

        @yield('content')

    </div>

</body>
</html>
