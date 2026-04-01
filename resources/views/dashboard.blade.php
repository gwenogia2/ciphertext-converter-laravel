<!DOCTYPE html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&display=swap" rel="stylesheet">
</head>

<body class="center">

<div class="card profile-card">
    
    <img src="/images/jane2.JPG" alt="Profile" class="profile-img">

    <h1 style="
    font-family: 'Pinyon Script', cursive;
    font-size: 42px;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(255,255,255,0.6)">Jane Gwenogia</h1>

    <p class="email">janegwenogia@email.com</p>

    <div class="info">
        <p><strong>Role:</strong> Songwriter</p>
        <p><strong>Status:</strong> Active</p>
    </div>

    <div class="actions">
        <a href="/logout" class="btn logout">Logout</a>
    </div>

</div>

</body>
</html>