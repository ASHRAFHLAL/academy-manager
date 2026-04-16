<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الكورسات</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2); /* أزرق-بنفسجي جذاب */
            color: #fff;
            font-family: Arial, sans-serif;
        }


        .card {
            background-color: rgba(255, 255, 255, 0.05);
            border: none;
        }


        .table th, .table td {
            vertical-align: middle;
            color: #050505;
        }

        .table-striped>tbody>tr:nth-of-type(odd) {
            background-color: rgba(255,255,255,0.1);
        }


        .btn-primary { background-color: #4f7ef0; border: none; }
        .btn-success { background-color: #28a745; border: none; }
        .btn-warning { background-color: #ffc107; border: none; color: #000; }
        .btn-info    { background-color: #17a2b8; border: none; }
        .btn-secondary { background-color: rgba(0,0,0,0.5); border: none; color: #fff; }


        h2.display-6, p.text-light {
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }


        .container {
            padding-top: 40px;
            padding-bottom: 40px;
        }
    </style>
</head>
<body>

    <div class="container">
        @yield('content')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
