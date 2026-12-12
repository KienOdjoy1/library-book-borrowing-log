
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Book Borrowing Log')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }
        nav {
            background: #243b53;
            padding: 18px 8%;
            display: flex;
            gap: 25px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            width: 84%;
            max-width: 1100px;
            margin: 35px auto;
        }
        .card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #00000010;
        }
        h1 { margin-top: 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th { background: #eaf0f6; }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 7px 0 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button, .btn {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 5px;
            background: #2864a5;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }
        .danger { background: #c0392b; }
        .success { color: #167a3f; }
        .error { color: #c0392b; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .actions form { margin: 0; }
        .actions button { white-space: nowrap; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('books.index') }}">Books</a>
        <a href="{{ route('borrowings.index') }}">Borrowing Log</a>
    </nav>

    <main class="container">
        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        @if($errors->any())
            <div class="card error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
