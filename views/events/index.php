<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Events') ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; }
        .topbar { background: #111827; color: white; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e5e7eb; text-decoration: none; margin-left: 18px; }
        .container { width: 85%; margin: 0 auto; padding: 36px 0; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #e5e7eb; padding: 12px; text-align: left; }
        th { background: #f1f5f9; }
        .alert { padding: 14px 18px; background: #dcfce7; color: #166534; border-radius: 10px; margin-bottom: 18px; }
        .button { display: inline-block; background: #2563eb; color: white; text-decoration: none; padding: 10px 14px; border-radius: 8px; }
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
        </nav>
    </header>
    <main class="container">
        <?php if (!empty($created)): ?>
            <div class="alert">Event form submitted successfully. Redirect response worked.</div>
        <?php endif; ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Event List</h1>
            <a class="button" href="/events/create">Create Event</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Total Tickets</th>
                    <th>Available</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($events) && is_array($events)): ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$event['id']) ?></td>
                        <td><strong><?= htmlspecialchars($event['title']) ?></strong></td>
                        <td><?= htmlspecialchars($event['location']) ?></td>
                        <td><?= htmlspecialchars($event['date']) ?></td>
                        <td><?= htmlspecialchars((string)$event['tickets_total']) ?></td>
                        <td><?= htmlspecialchars((string)$event['tickets_available']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No events found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>