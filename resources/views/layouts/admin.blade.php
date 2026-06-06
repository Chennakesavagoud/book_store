<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Panel')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            margin-bottom: 30px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar ul li {
            margin-bottom: 15px;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
        }
        .content {
            flex: 1;
            padding: 30px;
            background: #f4f4f4;
        }
        .cards {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            width: 250px;
            border-radius: 5px;
            box-shadow: 0 0 5px #ccc;
        }
        .card h3 {
            margin-bottom: 10px;
        }
        .card p {
            font-size: 25px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        button, .btn {
            padding: 5px 10px;
            cursor: pointer;
        }
        .btn-danger {
            background: red;
            color: white;
            border: none;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li><a href="{{ route('categories.index') }}">Categories</a></li>
<li><a href="{{ route('books.index') }}">Books</a></li>
            <li>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</li>

        </ul>
    </div>

    <!-- Page Content -->
    <div class="content">
        @yield('content')
    </div>
</div>
</body>
</html>