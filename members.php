<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$projectId = (int) ($_GET['id'] ?? 0);
$error = '';

// Check this project exists and the user is in it
$stmt = mysqli_prepare($conn,
        'SELECT p.project_name, m.member_role
     FROM projects p
     INNER JOIN project_members m ON m.project_id = p.project_id
     WHERE p.project_id = ? AND m.user_id = ?');
mysqli_stmt_bind_param($stmt, 'ii', $projectId, $me);
mysqli_stmt_execute($stmt);
$project = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$project) {
    header('Location: projects.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';

    if ($action === 'leave') {
        // LEAVE THE PROJECT
        if ($project['member_role'] === 'owner') {
            $error = "The project owner can't leave the project.";
        } else {
            $stmt = mysqli_prepare($conn,
                    'DELETE FROM project_members WHERE project_id = ? AND user_id = ?');
            mysqli_stmt_bind_param($stmt, 'ii', $projectId, $me);
            mysqli_stmt_execute($stmt);

            header('Location: projects.php');
            exit;
        }
    } else {
        // ADD A MEMBER
        $email = trim($_POST['member_email'] ?? '');

        $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $newUser = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$newUser) {
            $error = 'No GroopWork account uses that email.';
        } else {
            $newId = $newUser['user_id'];

            $stmt = mysqli_prepare($conn,
                    'SELECT member_id FROM project_members WHERE project_id = ? AND user_id = ?');
            mysqli_stmt_bind_param($stmt, 'ii', $projectId, $newId);
            mysqli_stmt_execute($stmt);

            if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
                $error = 'That person is already in this project.';
            } else {
                $stmt = mysqli_prepare($conn,
                        "INSERT INTO project_members (project_id, user_id, member_role, created_by)
                     VALUES (?, ?, 'member', ?)");
                mysqli_stmt_bind_param($stmt, 'iii', $projectId, $newId, $me);
                mysqli_stmt_execute($stmt);

                // Let them know they were added
                $message = 'You were added to ' . $project['project_name'];
                $stmt = mysqli_prepare($conn,
                        'INSERT INTO notifications (user_id, message, created_by) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'isi', $newId, $message, $me);
                mysqli_stmt_execute($stmt);

                header('Location: members.php?id=' . $projectId . '&added=1');
                exit;
            }
        }
    }
}

// Get everyone in the project
$stmt = mysqli_prepare($conn,
        'SELECT u.full_name, u.email, m.member_role, m.created_at
     FROM project_members m
     INNER JOIN users u ON u.user_id = m.user_id
     WHERE m.project_id = ?
     ORDER BY m.member_role DESC, u.full_name');
mysqli_stmt_bind_param($stmt, 'i', $projectId);
mysqli_stmt_execute($stmt);
$members = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Members - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <p><a href="group-dashboard.php?id=<?php echo $projectId; ?>">Back to Group Dashboard</a></p>

    <h1><?php echo htmlspecialchars($project['project_name']); ?>: Members</h1>
    <p>See who is in this project and add new members.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['added'])): ?>
        <p>Member added.</p>
    <?php endif; ?>

    <section>
        <h2>Members</h2>

        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($m['email']); ?></td>
                    <td><?php echo ucfirst($m['member_role']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($m['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Add a member</h2>
        <p>They need a GroopWork account first.</p>

        <form action="members.php?id=<?php echo $projectId; ?>" method="post">
            <p>
                <label for="member-email">Member's email *</label><br>
                <input type="email" id="member-email" name="member_email" required>
            </p>

            <hr>
            <p>* Required field</p>
            <p>
                <a href="group-dashboard.php?id=<?php echo $projectId; ?>">Cancel</a>
                <button type="submit" name="action" value="add">Add Member</button>
            </p>
        </form>
    </section>

    <?php if ($project['member_role'] !== 'owner'): ?>
        <section>
            <h2>Leave this project</h2>
            <p>Your tasks will stay in the project.</p>

            <form action="members.php?id=<?php echo $projectId; ?>" method="post">
                <p><button type="submit" name="action" value="leave">Leave Project</button></p>
            </form>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
