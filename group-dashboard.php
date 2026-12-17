<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$projectId = (int) ($_GET['id'] ?? 0);
$error = '';

// Runs a prepared query and returns all its rows
function fetchRows(mysqli $conn, string $sql, string $types, ...$params): array {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// The project, only if this user is in it
$project = fetchRows($conn,
    'SELECT p.project_name, p.description, p.due_date
     FROM projects p
     INNER JOIN project_members m ON m.project_id = p.project_id
     WHERE p.project_id = ? AND m.user_id = ?',
    'ii', $projectId, $me)[0] ?? null;

if (!$project) {
    header('Location: projects.php');
    exit;
}

// Am I the owner of this project?
$myRole = fetchRows($conn,
        'SELECT member_role FROM project_members WHERE project_id = ? AND user_id = ?',
        'ii', $projectId, $me)[0]['member_role'] ?? '';
$isOwner = ($myRole === 'owner');
$deleteError = '';

// ADD A SHARED LINK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_link') {
    $title = trim($_POST['link_title'] ?? '');
    $url = trim($_POST['link_url'] ?? '');

    // Only allow real web addresses (no javascript: links)
    $isWebAddress = filter_var($url, FILTER_VALIDATE_URL)
        && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);

    if ($title === '' || !$isWebAddress) {
        $error = 'Please enter a link name and a web address starting with https://';
    } else {
        $stmt = mysqli_prepare($conn,
            'INSERT INTO project_links (project_id, link_title, link_url, created_by) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'issi', $projectId, $title, $url, $me);
        mysqli_stmt_execute($stmt);

        header('Location: group-dashboard.php?id=' . $projectId . '&added=1');
        exit;
    }
}

// UPDATE A TASK'S STATUS (only your own or unassigned (global) tasks)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'status') {
    $taskId = (int) ($_POST['task_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, ['todo', 'in_progress', 'done'], true)) {
        $stmt = mysqli_prepare($conn,
                'UPDATE tasks SET status = ?
             WHERE task_id = ? AND project_id = ?
               AND (assigned_to IS NULL OR assigned_to = ?)');
        mysqli_stmt_bind_param($stmt, 'siii', $status, $taskId, $projectId, $me);
        mysqli_stmt_execute($stmt);
    }

    header('Location: group-dashboard.php?id=' . $projectId);
    exit;
}

// DELETE THE PROJECT (owner only, must type the group name to confirm)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_project') {
    $confirmName = trim($_POST['confirm_name'] ?? '');

    if (!$isOwner) {
        $deleteError = 'Only the project owner can delete this group.';
    } elseif ($confirmName !== $project['project_name']) {
        $deleteError = 'The name you typed does not match. Group not deleted.';
    } else {
        // Members, tasks, events and links are removed by ON DELETE CASCADE
        $stmt = mysqli_prepare($conn, 'DELETE FROM projects WHERE project_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $projectId);
        mysqli_stmt_execute($stmt);

        header('Location: projects.php');
        exit;
    }
}

// LEAVE THE PROJECT (non-owners only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'leave_project') {
    if (!$isOwner) {
        $stmt = mysqli_prepare($conn,
                'DELETE FROM project_members WHERE project_id = ? AND user_id = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $projectId, $me);
        mysqli_stmt_execute($stmt);

        header('Location: projects.php');
        exit;
    }
}

// Tasks
$tasks = fetchRows($conn,
        "SELECT t.task_id, t.task_name, t.due_date, t.status, t.assigned_to, u.full_name AS assignee
     FROM tasks t
     LEFT JOIN users u ON u.user_id = t.assigned_to
     WHERE t.project_id = ?
     ORDER BY t.status = 'done', t.due_date IS NULL, t.due_date",
        'i', $projectId);

$doneCount = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));

// Members
$members = fetchRows($conn,
    'SELECT u.full_name, m.member_role
     FROM project_members m
     INNER JOIN users u ON u.user_id = m.user_id
     WHERE m.project_id = ?
     ORDER BY m.member_role DESC, u.full_name',
    'i', $projectId);

// Shared links
$links = fetchRows($conn,
    'SELECT l.link_title, l.link_url, u.full_name
     FROM project_links l
     INNER JOIN users u ON u.user_id = l.created_by
     WHERE l.project_id = ?
     ORDER BY l.created_at DESC',
    'i', $projectId);

// Upcoming events
$events = fetchRows($conn,
    'SELECT event_title, event_start
     FROM calendar_events
     WHERE project_id = ? AND event_start >= NOW()
     ORDER BY event_start
     LIMIT 5',
    'i', $projectId);

$statusNames = ['todo' => 'To do', 'in_progress' => 'In progress', 'done' => 'Done'];
?>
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
        <p><a href="tasks.php?project=<?php echo $projectId; ?>">Add tasks</a></p>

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
                        <td>
                            <?php if ($t['assigned_to'] === null || (int) $t['assigned_to'] === $me): ?>
                                <form action="group-dashboard.php?id=<?php echo $projectId; ?>" method="post">
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="task_id" value="<?php echo $t['task_id']; ?>">
                                    <select name="status">
                                        <?php foreach ($statusNames as $value => $label): ?>
                                            <option value="<?php echo $value; ?>"
                                                    <?php if ($t['status'] === $value) echo 'selected'; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            <?php else: ?>
                                <?php echo $statusNames[$t['status']]; ?>
                            <?php endif; ?>
                        </td>                    </tr>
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

    <?php if ($isOwner): ?>
        <section>
            <h2>Danger zone</h2>
            <p>Deleting this group permanently removes its tasks, events, links and members. This cannot be undone.</p>

            <?php if ($deleteError): ?>
                <p><?php echo htmlspecialchars($deleteError); ?></p>
            <?php endif; ?>

            <form action="group-dashboard.php?id=<?php echo $projectId; ?>" method="post">
                <input type="hidden" name="action" value="delete_project">
                <p>
                    <label for="confirm-name">Type <strong><?php echo htmlspecialchars($project['project_name']); ?></strong> to confirm</label><br>
                    <input type="text" id="confirm-name" name="confirm_name" autocomplete="off" required>
                </p>
                <p><button type="submit" class="danger-button">Delete group</button></p>
            </form>
        </section>
        </section>
    <?php else: ?>
        <section>
            <h2>Leave group</h2>
            <p>Leaving removes you from this group. Tasks assigned to you stay in the group.</p>
            <form action="group-dashboard.php?id=<?php echo $projectId; ?>" method="post">
                <input type="hidden" name="action" value="leave_project">
                <p><button type="submit" class="danger-button">Leave group</button></p>
            </form>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
