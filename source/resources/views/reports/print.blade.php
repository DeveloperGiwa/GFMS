<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>

    <style>

        body{
            font-family:Arial,sans-serif;
            margin:40px;
            color:#222;
        }

        h1{
            text-align:center;
            margin-bottom:10px;
        }

        .meta{
            text-align:center;
            color:#666;
            margin-bottom:30px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#2563eb;
            color:white;
        }

        .footer{
            margin-top:40px;
            text-align:center;
            color:#666;
            font-size:13px;
        }

        @media print{
            button{
                display:none;
            }
        }

    </style>

</head>

<body>

<button onclick="window.print()">
    🖨 Print Report
</button>

<h1>{{ $title }}</h1>

<div class="meta">
    Generated on {{ now()->format('d M Y h:i A') }}
</div>

{!! session('report_html') !!}

<div class="footer">

    Geewa Premium Table Water Factory Management System (GFMS)

</div>

</body>
</html>
