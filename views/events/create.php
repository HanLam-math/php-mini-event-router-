<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Create Event') ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; }
        .topbar { background: #111827; color: white; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e5e7eb; text-decoration: none; margin-left: 18px; }
        .container { width: 85%; margin: 0 auto; padding: 36px 0; }
        .form-card { background: white; padding: 24px; border: 1px solid #e5e7eb; border-radius: 14px; max-width: 520px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .button { background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <header class="topbar">
        <strong>PHP Mini Event Router</strong>
        <nav><a href="/">Home</a><a href="/events">Events</a><a href="/events/create">Create Event</a><a href="/health">Health</a><a href="/login">Login</a></nav>
    </header>
    <main class="container">
        <h1>Create Event</h1>
        <p>This form submits to <code>POST /events</code>.</p>
        <form class="form-card" method="POST" action="/events">
            <div class="form-group"><label>Event Title</label><input type="text" name="title" placeholder="AI Summit 2026"></div>
            <div class="form-group"><label>Location</label><input type="text" name="location" placeholder="Hall A"></div>
            <div class="form-group"><label>Total Tickets</label><input type="number" name="tickets_total" placeholder="100"></div>
            <div class="form-group"><label>Available Tickets</label><input type="number" name="tickets_available" placeholder="50"></div>
            <button class="button" type="submit">Save Event</button>
            <a class="button" style="background:#64748b;" href="/events">Back</a>
        </form>
    </main>
</body>
</html>