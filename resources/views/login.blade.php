<!DOCTYPE html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>

<body class="center">

<div class="card">
    <h1>Login</h1>

    <form action="/login" method="POST">
        <!-- Kalau pakai Laravel, wajib CSRF -->
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Input your email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Input your password" required>
        </div>

        <div class="form-group">
            <button type="submit">Login</button>
        </div>
    </form>

    <p>Don't have an account? <a href="/register">Register</a></p>

    <a href="/dashboard">Dashboard</a>
</div>

</body>
</html>