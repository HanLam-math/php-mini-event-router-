<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Home') ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; color: #0f172a; }
        .topbar { background: #111827; color: white; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e5e7eb; text-decoration: none; margin-left: 18px; }
        .container { width: 85%; margin: 0 auto; padding: 36px 0; }
        .hero { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px; padding: 32px; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .card { background: white; border: 1px solid #e5e7eb; border-radius: 14px; padding: 22px; }
        .alert { padding: 14px 18px; background: #dcfce7; color: #166534; border-radius: 10px; margin-bottom: 18px; }
    </style>
</head>
<body>
    <header class="topbar">
        <strong>PHP Mini Event Router</strong>
        <nav>
            <a href="/">Home</a>
            <a href="/events">Events</a>
            <a href="/events/create">Create Event</a>
            <a href="/health">Health</a>
            <a href="/login">Login</a>
            <a href="/logout">Logout</a>
        </nav>
    </header>
    <main class="container">
        <?php if (($_GET['login'] ?? '') === 'success'): ?>
            <div class="alert">Login request processed successfully. You were redirected.</div>
        <?php endif; ?>
        <section class="hero">
            <h1><?= htmlspecialchars($title ?? 'Mini Event Routing App') ?></h1>
            <p><?= htmlspecialchars($message ?? '') ?></p>
        </section>
        <section class="grid">
            <div class="card"><h3>HTML Response</h3><p>Visit <code>/</code> or <code>/events</code>.</p></div>
            <div class="card"><h3>JSON Response</h3><p>Visit <code>/health</code>.</p></div>
            <div class="card"><h3>Redirect Response</h3><p>Visit <code>/go-home</code> or login form.</p></div>
            <div class="card"><h3>404/405</h3><p>Try <code>/unknown</code> or <code>POST /health</code>.</p></div>
        </section>
    </main>
</body>
</html> 