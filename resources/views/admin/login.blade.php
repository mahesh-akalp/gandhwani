<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin Login – Gandhwani Contest</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="adm">
<div class="lg">
    <div class="lg-art">
        <h2>Gandhwani<br><span>Video Creative Contest</span></h2>
        <p>कंटेंट बनाओ – इनाम पाओ<br>Manage applications and contact messages in one place.</p>
    </div>
    <div class="lg-form">
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <h1>Welcome back</h1>
            <p class="sub">Sign in to the admin panel</p>
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>Password <input type="password" name="password" required></label>
            @error('email')<p class="err">{{ $message }}</p>@enderror
            <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="btn btn-p">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
