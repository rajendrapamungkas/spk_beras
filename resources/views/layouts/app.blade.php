<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Beras BULOG</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        .sidebar{
            width: 260px;
            height: 100vh;
            position: fixed;
            background: #1e293b;
            color: white;
            overflow-y: auto;
        }

        .sidebar h4{
            font-weight: bold;
        }

        .sidebar a{
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 4px 10px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: #334155;
            color: white;
        }

        .content{
            margin-left: 260px;
            padding: 20px;
        }

        .topbar{
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card-dashboard{
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .menu-title{
            font-size: 12px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-top: 20px;
            margin-left: 20px;
        }
.table {
    border-radius: 15px;
    overflow: hidden;
}

.card {
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-3px);
}

.sidebar::-webkit-scrollbar{
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb{
    background: #475569;
    border-radius: 10px;
}
.sidebar a.active{
    background: #2563eb;
    color: white;
}
    </style>

</head>
<body>

    @include('partials.sidebar')

    <div class="content">

        @include('partials.topbar')

        @yield('content')

        @include('partials.footer')

    </div>

</body>
</html>