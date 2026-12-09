<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Projects - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>My Projects</h1>
    <p>Your group projects in one place</p>
    <p><a href="create-project.php">New Project</a></p>

    <?php if (count($projects) === 0): ?>

        <section>
            <h2>No projects yet</h2>
            <p>Create your first project to get started.</p>
        </section>

    <?php else: ?>

        <section>
            <?php foreach ($projects as $p): ?>
                <article>
                    <h2><?php echo htmlspecialchars($p['project_name']); ?></h2>
                    <p>Due <?php echo date('F j, Y', strtotime($p['due_date'])); ?></p>

                    <?php if ($p['total_tasks'] > 0): ?>
                        <p>
                            <label for="progress-<?php echo $p['project_id']; ?>">Project progress</label>
                            <progress id="progress-<?php echo $p['project_id']; ?>"
                                      value="<?php echo $p['done_tasks']; ?>"
                                      max="<?php echo $p['total_tasks']; ?>"></progress>
                            <?php echo $p['done_tasks']; ?> of <?php echo $p['total_tasks']; ?> tasks done
                        </p>
                    <?php else: ?>
                        <p>No tasks yet</p>
                    <?php endif; ?>

                    <p>
                        <a href="group-dashboard.php?id=<?php echo $p['project_id']; ?>">Open Project</a> |
                        <a href="tasks.php?project=<?php echo $p['project_id']; ?>">Tasks</a> |
                        <a href="members.php?id=<?php echo $p['project_id']; ?>">Members</a>
                    </p>
                </article>
            <?php endforeach; ?>
        </section>

    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
