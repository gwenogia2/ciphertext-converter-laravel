<!DOCTYPE html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&display=swap" rel="stylesheet">
</head>

<body class="center">

<div class="card profile-card">
    
    <h1 style="
    font-family: 'Pinyon Script', cursive;
    font-size: 42px;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(255,255,255,0.6)">
        Data Pengguna
    </h1>

    <table class="table-custom">
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Password</th>
        </tr>

        @foreach($pengguna as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->password }}</td>
        </tr>
        @endforeach
    </table>

    <div class="actions">
        <a href="/logout" class="btn logout">Logout</a>
    </div>

</div>

</body>
</html>