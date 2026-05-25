<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Demo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; }
        .topbar { background: #111827; color: white; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e5e7eb; text-decoration: none; margin-left: 18px; }
        .container { width: 85%; margin: 0 auto; padding: 36px 0; }
        .form-card { background: white; padding: 24px; border: 1px solid #e5e7eb; border-radius: 14px; max-width: 520px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .button { background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <header class="topbar">
        <strong>PHP Mini Event Router</strong>
        <nav><a href="/">Home</a><a href="/events">Events</a><a href="/events/create">Create Event</a><a href="/health">Health</a><a href="/login">Login</a></nav>
    </header>
    <main class="container">
        <h1>Login Demo</h1>
        <form class="form-card" method="POST" action="/health">
            <div class="form-group"><label>Email</label><input type="email" name="email" placeholder="student@example.com"></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" value="123456"></div>
            <button class="button" type="submit">Login</button>
        </form>
    </main>
</body>
</html>