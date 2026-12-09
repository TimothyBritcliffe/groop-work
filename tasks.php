<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tasks - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Tasks</h1>

    <?php if (count($projects) === 0): ?>

        <p>You need a project before you can add tasks.
            <a href="create-project.php">Create a project</a></p>

    <?php else: ?>

        <!-- Choose a project -->
        <form action="tasks.php" method="get">
            <p>
                <label for="project">Project</label><br>
                <select id="project" name="project" required>
                    <option value="">Choose a project</option>
                    <?php foreach ($projects as $p): ?>
                        <option value="<?php echo $p['project_id']; ?>"
                                <?php if ($p['project_id'] === $projectId) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($p['project_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Show tasks</button>
            </p>
        </form>
        <hr>

        <?php if ($project): ?>

            <h2><?php echo htmlspecialchars($project['project_name']); ?></h2>
            <p><a href="group-dashboard.php?id=<?php echo $projectId; ?>">Back to Group Dashboard</a></p>

            <?php if ($error): ?>
                <p><?php echo $error; ?></p>
            <?php elseif (isset($_GET['added'])): ?>
                <p>Task added.</p>
            <?php endif; ?>

            <section>
                <h3>Task list</h3>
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
                            <td>
                                <?php echo htmlspecialchars($t['task_name']); ?>
                                <?php if ($t['description']): ?>
                                    <br><small><?php echo htmlspecialchars($t['description']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $t['assignee'] ? htmlspecialchars($t['assignee']) : 'Nobody'; ?></td>
                            <td><?php echo $t['due_date'] ? date('M j, Y', strtotime($t['due_date'])) : 'No due date'; ?></td>
                            <td>
                                <form action="tasks.php?project=<?php echo $projectId; ?>" method="post">
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="task_id" value="<?php echo $t['task_id']; ?>">
                                    <label for="status-<?php echo $t['task_id']; ?>" hidden>Status</label>
                                    <select id="status-<?php echo $t['task_id']; ?>" name="status">
                                        <?php foreach ($statusNames as $value => $label): ?>
                                            <option value="<?php echo $value; ?>"
                                                    <?php if ($t['status'] === $value) echo 'selected'; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section>
                <h3>Add a task</h3>
                <form action="tasks.php?project=<?php echo $projectId; ?>" method="post">
                    <input type="hidden" name="action" value="add">

                    <p>
                        <label for="task-name">Task name *</label><br>
                        <input type="text" id="task-name" name="task_name" maxlength="150" required>
                    </p>

                    <p>
                        <label for="description">Description (optional)</label><br>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </p>

                    <p>
                        <label for="assigned-to">Assigned to</label><br>
                        <select id="assigned-to" name="assigned_to">
                            <option value="0">Nobody yet</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?php echo $m['user_id']; ?>">
                                    <?php echo htmlspecialchars($m['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>

                    <p>
                        <label for="due-date">Due date (optional)</label><br>
                        <input type="date" id="due-date" name="due_date">
                    </p>

                    <hr>
                    <p>* Required field</p>
                    <p><button type="submit">Add Task</button></p>
                </form>
            </section>

        <?php else: ?>
            <p>Choose a project to see and add its tasks.</p>
        <?php endif; ?>

    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
