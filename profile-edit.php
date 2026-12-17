<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';

// Get the user's current details
$stmt = mysqli_prepare($conn, 'SELECT full_name, email FROM users WHERE user_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $me);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    header('Location: logout.php');
    exit;
}

$name = $user['full_name'];
$email = $user['email'];

// Delete the profile: clear every table that references this user, then the user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_profile') {
    $me = (int) $_SESSION['user_id'];

    // Confirm it's really them
    $stmt = mysqli_prepare($conn, 'SELECT password_hash FROM users WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $me);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$row || !password_verify($_POST['confirm_password'] ?? '', $row['password_hash'])) {
        $error = 'Incorrect password. Profile not deleted.';
    } else {
        // [sql, bind types] — run top to bottom, user row last
        $cleanup = [
            // Groups I own or created (members/tasks/events/links cascade)
                ["DELETE p FROM projects p
              INNER JOIN project_members m ON m.project_id = p.project_id
              WHERE m.user_id = ? AND m.member_role = 'owner'", 'i'],
                ['DELETE FROM projects WHERE created_by = ?', 'i'],
            // My footprint in other people's groups
                ['UPDATE tasks SET assigned_to = NULL WHERE assigned_to = ?', 'i'],
                ['DELETE FROM task_comments WHERE created_by = ?', 'i'],
                ['DELETE FROM tasks WHERE created_by = ?', 'i'],
                ['DELETE FROM calendar_events WHERE created_by = ?', 'i'],
                ['DELETE FROM project_links WHERE created_by = ?', 'i'],
                ['DELETE FROM notifications WHERE user_id = ? OR created_by = ?', 'ii'],
                ['DELETE FROM support_messages WHERE created_by = ?', 'i'],
                ['DELETE FROM admin_settings WHERE created_by = ?', 'i'],
            // Memberships I created for others: hand created_by to them, keep them in
                ['UPDATE project_members SET created_by = user_id WHERE created_by = ?', 'i'],
                ['DELETE FROM project_members WHERE user_id = ?', 'i'],
                ['UPDATE users SET created_by = NULL WHERE created_by = ?', 'i'],
            // Finally, the account itself
                ['DELETE FROM users WHERE user_id = ?', 'i'],
        ];

        mysqli_begin_transaction($conn);
        try {
            foreach ($cleanup as [$sql, $types]) {
                $stmt = mysqli_prepare($conn, $sql);
                if ($types === 'ii') {
                    mysqli_stmt_bind_param($stmt, $types, $me, $me);
                } else {
                    mysqli_stmt_bind_param($stmt, $types, $me);
                }
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception(mysqli_stmt_error($stmt));
                }
            }
            mysqli_commit($conn);

            $_SESSION = [];
            session_destroy();
            header('Location: home.php');
            exit;
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = 'Could not delete your profile. Nothing was removed.';
        }
    }
}

// Save the changes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete_profile') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Is someone else using this email?
    $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email = ? AND user_id != ?');
    mysqli_stmt_bind_param($stmt, 'si', $email, $me);
    mysqli_stmt_execute($stmt);
    $taken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter your name and a valid email.';
    } elseif ($taken) {
        $error = 'That email is already being used.';
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE users SET full_name = ?, email = ? WHERE user_id = ?');
        mysqli_stmt_bind_param($stmt, 'ssi', $name, $email, $me);
        mysqli_stmt_execute($stmt);

        header('Location: account.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Edit profile</h1>
    <p>Update your name and email.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['saved'])): ?>
        <p>Your profile was saved.</p>
    <?php endif; ?>

    <form action="profile-edit.php" method="post">
        <p>
            <label for="full-name">Full name *</label><br>
            <input type="text" id="full-name" name="full_name" maxlength="100"
                   value="<?php echo htmlspecialchars($name); ?>" required>
        </p>

        <p>
            <label for="email">Email *</label><br>
            <input type="email" id="email" name="email" maxlength="150"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </p>

        <hr>
        <p>* Required field</p>
        <p>
            <button type="submit">Save changes</button>
        </p>
    </form>

    <section>
        <h2>Security</h2>
        <p><a href="reset-password.php">Reset password</a></p>
        <p><a href="logout.php">Log out</a></p>
        <hr>
        <h3>Delete profile</h3>
        <p>Permanently deletes your account and any groups you own. This cannot be undone.</p>
        <form action="profile-edit.php" method="post">
            <input type="hidden" name="action" value="delete_profile">
            <p>
                <label for="confirm-password">Enter your password to confirm</label><br>
                <input type="password" id="confirm-password" name="confirm_password" required>
            </p>
            <p><button type="submit" class="danger-button">Delete profile</button></p>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
