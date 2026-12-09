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
