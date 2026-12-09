<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];

// Runs a prepared query and returns all its rows
function fetchRows(mysqli $conn, string $sql, string $types, ...$params): array {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Mark all notifications as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mark_read') {
    $stmt = mysqli_prepare($conn, 'UPDATE notifications SET is_read = 1 WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $me);
    mysqli_stmt_execute($stmt);

    header('Location: dashboard.php');
    exit;
}

// The user's name
$user = fetchRows($conn, 'SELECT full_name FROM users WHERE user_id = ?', 'i', $me)[0] ?? null;
if (!$user) {
    header('Location: logout.php');
    exit;
}

// Open tasks assigned to this user
$tasks = fetchRows($conn,
        "SELECT t.task_name, t.due_date, t.status, p.project_id, p.project_name
     FROM tasks t
     INNER JOIN projects p ON p.project_id = t.project_id
     INNER JOIN project_members m ON m.project_id = t.project_id AND m.user_id = ?
     WHERE t.assigned_to = ? AND t.status <> 'done'
     ORDER BY t.due_date IS NULL, t.due_date
     LIMIT 10",
        'ii', $me, $me);

// Projects due soon
$projects = fetchRows($conn,
        "SELECT p.project_id, p.project_name, p.due_date
     FROM projects p
     INNER JOIN project_members m ON m.project_id = p.project_id
     WHERE m.user_id = ? AND p.status = 'active' AND p.due_date >= CURDATE()
     ORDER BY p.due_date
     LIMIT 5",
        'i', $me);

// Next events
$events = fetchRows($conn,
        'SELECT e.event_title, e.event_start, p.project_name
     FROM calendar_events e
     INNER JOIN projects p ON p.project_id = e.project_id
     INNER JOIN project_members m ON m.project_id = e.project_id
     WHERE m.user_id = ? AND e.event_start >= NOW()
     ORDER BY e.event_start
     LIMIT 5',
        'i', $me);

// Unread notifications
$notifications = fetchRows($conn,
        'SELECT message, created_at
     FROM notifications
     WHERE user_id = ? AND is_read = 0
     ORDER BY created_at DESC
     LIMIT 5',
        'i', $me);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?></h1>
    <p>Here's what's happening in your projects.</p>
    <p>
        <a href="create-project.php">New Project</a> |
        <a href="projects.php">My Projects</a> |
        <a href="tasks.php">Tasks</a> |
        <a href="my-calendar.php">My Calendar</a>
    </p>
    <hr>

    <section>
        <h2>My tasks</h2>
        <table>
            <thead>
            <tr>
                <th>Task</th>
                <th>Project</th>
                <th>Due date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($tasks) === 0): ?>
                <tr><td colspan="4">No open tasks assigned to you.</td></tr>
            <?php endif; ?>

            <?php foreach ($tasks as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['task_name']); ?></td>
                    <td>
                        <a href="tasks.php?project=<?php echo $t['project_id']; ?>">
                            <?php echo htmlspecialchars($t['project_name']); ?>
                        </a>
                    </td>
                    <td>
                        <?php echo $t['due_date'] ? date('M j, Y', strtotime($t['due_date'])) : 'No due date'; ?>
                    </td>
                    <td><?php echo ucfirst(str_replace('_', ' ', $t['status'])); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Projects due soon</h2>
        <?php if (count($projects) === 0): ?>
            <p>No upcoming project deadlines.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($projects as $p): ?>
                    <li>
                        <a href="group-dashboard.php?id=<?php echo $p['project_id']; ?>">
                            <?php echo htmlspecialchars($p['project_name']); ?>
                        </a>
                        (due <?php echo date('M j, Y', strtotime($p['due_date'])); ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section>
        <h2>Upcoming events</h2>
        <?php if (count($events) === 0): ?>
            <p>No upcoming events.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($events as $e): ?>
                    <li>
                        <?php echo date('D, M j, g:i A', strtotime($e['event_start'])); ?>:
                        <?php echo htmlspecialchars($e['event_title']); ?>
                        (<?php echo htmlspecialchars($e['project_name']); ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <aside>
        <h2>Notifications</h2>
        <?php if (count($notifications) === 0): ?>
            <p>You're all caught up.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($notifications as $n): ?>
                    <li>
                        <?php echo htmlspecialchars($n['message']); ?>
                        <br><small><?php echo date('M j, g:i A', strtotime($n['created_at'])); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
            <form action="dashboard.php" method="post">
                <button type="submit" name="action" value="mark_read">Mark all as read</button>
            </form>
        <?php endif; ?>
    </aside>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
