<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo htmlspecialchars($project['project_name']); ?> - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <p><a href="projects.php">Back to My Projects</a></p>

    <h1><?php echo htmlspecialchars($project['project_name']); ?></h1>
    <?php if ($project['description']): ?>
        <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
    <?php endif; ?>
    <p>Due <?php echo date('F j, Y', strtotime($project['due_date'])); ?></p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['added'])): ?>
        <p>Link added.</p>
    <?php endif; ?>

    <section>
        <h2>Progress</h2>
        <?php if (count($tasks) === 0): ?>
            <p>No tasks to track yet.</p>
        <?php else: ?>
            <p>
                <label for="progress">Project progress</label>
                <progress id="progress" value="<?php echo $doneCount; ?>"
                          max="<?php echo count($tasks); ?>"></progress>
                <?php echo $doneCount; ?> of <?php echo count($tasks); ?> tasks done
            </p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Tasks</h2>
        <p><a href="tasks.php?project=<?php echo $projectId; ?>">Add or update tasks</a></p>

        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Assigned to</th>
                    <th>Due date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($tasks) === 0): ?>
                    <tr><td colspan="4">No tasks yet.</td></tr>
                <?php endif; ?>

                <?php foreach ($tasks as $t): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($t['task_name']); ?></td>
                        <td><?php echo $t['assignee'] ? htmlspecialchars($t['assignee']) : 'Nobody'; ?></td>
                        <td><?php echo $t['due_date'] ? date('M j, Y', strtotime($t['due_date'])) : 'No due date'; ?></td>
                        <td><?php echo $statusNames[$t['status']]; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Group members</h2>
        <ul>
            <?php foreach ($members as $m): ?>
                <li>
                    <?php echo htmlspecialchars($m['full_name']); ?>
                    <?php if ($m['member_role'] === 'owner') echo '(Owner)'; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="members.php?id=<?php echo $projectId; ?>">Add or manage members</a></p>
    </section>

    <section>
        <h2>Shared links</h2>
        <?php if (count($links) === 0): ?>
            <p>No links yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($links as $l): ?>
                    <li>
                        <a href="<?php echo htmlspecialchars($l['link_url']); ?>" target="_blank" rel="noopener">
                            <?php echo htmlspecialchars($l['link_title']); ?>
                        </a>
                        <small>added by <?php echo htmlspecialchars($l['full_name']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="group-dashboard.php?id=<?php echo $projectId; ?>" method="post">
            <p>
                <label for="link-title">Link name *</label><br>
                <input type="text" id="link-title" name="link_title" maxlength="150" required>
            </p>
            <p>
                <label for="link-url">Web address *</label><br>
                <input type="url" id="link-url" name="link_url" maxlength="500" placeholder="https://" required>
            </p>
            <p><button type="submit" name="action" value="add_link">Add Link</button></p>
        </form>
    </section>

    <section>
        <h2>Upcoming events</h2>
        <?php if (count($events) === 0): ?>
            <p>No events yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($events as $e): ?>
                    <li>
                        <?php echo date('D, M j, g:i A', strtotime($e['event_start'])); ?>:
                        <?php echo htmlspecialchars($e['event_title']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p><a href="my-calendar.php">Open Calendar</a></p>
    </section>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
