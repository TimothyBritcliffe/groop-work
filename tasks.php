<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';
$projectId = (int) ($_GET['project'] ?? 0);

// Runs a prepared query and returns all its rows
function fetchRows(mysqli $conn, string $sql, string $types, ...$params): array {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// For membership check
$projects = fetchRows($conn,
        'SELECT p.project_id, p.project_name
     FROM projects p
     INNER JOIN project_members m ON m.project_id = p.project_id
     WHERE m.user_id = ?
     ORDER BY p.project_name',
        'i', $me);

// Is the chosen project one of theirs?
$project = null;
foreach ($projects as $p) {
    if ($p['project_id'] === $projectId) {
        $project = $p;
    }
}

$members = [];
if ($project) {
    // People in this project, for "Assigned to"
    $members = fetchRows($conn,
            'SELECT u.user_id, u.full_name
         FROM project_members m
         INNER JOIN users u ON u.user_id = m.user_id
         WHERE m.project_id = ?
         ORDER BY u.full_name',
            'i', $projectId);
    $memberIds = array_column($members, 'user_id');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'add') {
            // ADD A TASK
            $name = trim($_POST['task_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $dueDate = $_POST['due_date'] ?? '';
            $assignedTo = (int) ($_POST['assigned_to'] ?? 0);

            if ($dueDate === '') {
                $dueDate = null;
            }
            if ($assignedTo === 0) {
                $assignedTo = null;
            }

            if ($name === '') {
                $error = 'Please enter a task name.';
            } elseif ($dueDate !== null && !DateTime::createFromFormat('Y-m-d', $dueDate)) {
                $error = 'Please enter a valid due date.';
            } elseif ($assignedTo !== null && !in_array($assignedTo, $memberIds)) {
                $error = 'Please choose someone in this project.';
            } else {
                $stmt = mysqli_prepare($conn,
                        'INSERT INTO tasks (project_id, assigned_to, task_name, description, due_date, created_by)
                     VALUES (?, ?, ?, ?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'iisssi',
                        $projectId, $assignedTo, $name, $description, $dueDate, $me);
                mysqli_stmt_execute($stmt);

                // Tell the person it was assigned to
                if ($assignedTo !== null && $assignedTo !== $me) {
                    $message = 'You were assigned "' . $name . '" in ' . $project['project_name'];
                    $stmt = mysqli_prepare($conn,
                            'INSERT INTO notifications (user_id, message, created_by) VALUES (?, ?, ?)');
                    mysqli_stmt_bind_param($stmt, 'isi', $assignedTo, $message, $me);
                    mysqli_stmt_execute($stmt);
                }

                header('Location: group-dashboard.php?id=' . $projectId);
                exit;
            }
        }
    }
}
?>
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

        <?php if ($project): ?>

            <h2><?php echo htmlspecialchars($project['project_name']); ?></h2>
            <p><a href="group-dashboard.php?id=<?php echo $projectId; ?>">Back to Group Dashboard</a></p>

            <?php if ($error): ?>
                <p><?php echo $error; ?></p>
            <?php elseif (isset($_GET['added'])): ?>
                <p>Task added.</p>
            <?php endif; ?>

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
            <p>That project could not be found. <a href="projects.php">Back to My Projects</a></p>
        <?php endif; ?>

    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
