<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';
$message = '';

// Only admins can use this page
$stmt = mysqli_prepare($conn, 'SELECT role FROM users WHERE user_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $me);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || $user['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_setting') {
        // ADD OR UPDATE A SITE SETTING
        $name = trim($_POST['setting_name'] ?? '');
        $value = trim($_POST['setting_value'] ?? '');

        if ($name === '' || $value === '') {
            $error = 'Please enter a setting name and value.';
        } else {
            // A new name adds a row; an existing name updates its value
            $stmt = mysqli_prepare($conn,
                'INSERT INTO admin_settings (setting_name, setting_value, created_by)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
            mysqli_stmt_bind_param($stmt, 'ssi', $name, $value, $me);
            mysqli_stmt_execute($stmt);

            header('Location: admin-settings.php?saved=setting');
            exit;
        }
    } elseif ($action === 'reset_password') {
        // GIVE A USER A TEMPORARY PASSWORD (for "Forgot password" requests)
        $email = trim($_POST['user_email'] ?? '');
        $temp = $_POST['temp_password'] ?? '';

        if (strlen($temp) < 8) {
            $error = 'The temporary password must be at least 8 characters.';
        } else {
            $hash = password_hash($temp, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, 'UPDATE users SET password_hash = ? WHERE email = ?');
            mysqli_stmt_bind_param($stmt, 'ss', $hash, $email);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) === 1) {
                header('Location: admin-settings.php?saved=password');
                exit;
            }
            $error = 'No account uses that email.';
        }
    }
}

if (($_GET['saved'] ?? '') === 'setting') {
    $message = 'Setting saved.';
} elseif (($_GET['saved'] ?? '') === 'password') {
    $message = 'Password changed. Tell the user their temporary password and ask them to change it.';
}

// All site settings
$settings = mysqli_fetch_all(mysqli_query($conn,
    'SELECT s.setting_name, s.setting_value, s.created_at, u.full_name
     FROM admin_settings s
     INNER JOIN users u ON u.user_id = s.created_by
     ORDER BY s.setting_name'), MYSQLI_ASSOC);

// All support messages, newest first
$messages = mysqli_fetch_all(mysqli_query($conn,
    'SELECT m.subject, m.message_text, m.created_at, u.full_name, u.email
     FROM support_messages m
     INNER JOIN users u ON u.user_id = m.created_by
     ORDER BY m.created_at DESC'), MYSQLI_ASSOC);

// All users
$users = mysqli_fetch_all(mysqli_query($conn,
    'SELECT full_name, email, role, created_at FROM users ORDER BY full_name'), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Settings - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Admin Settings</h1>
    <p>Manage site settings, support messages and user passwords.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <section>
        <h2>Site settings</h2>

        <table>
            <thead>
                <tr>
                    <th>Setting</th>
                    <th>Value</th>
                    <th>Added by</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($settings) === 0): ?>
                    <tr><td colspan="4">No settings yet.</td></tr>
                <?php endif; ?>

                <?php foreach ($settings as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['setting_name']); ?></td>
                        <td><?php echo htmlspecialchars($s['setting_value']); ?></td>
                        <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($s['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Add or change a setting</h3>
        <p><small>Use an existing name to change its value.</small></p>
        <form action="admin-settings.php" method="post">
            <p>
                <label for="setting-name">Setting name *</label><br>
                <input type="text" id="setting-name" name="setting_name" maxlength="100"
                       placeholder="site_notice" required>
            </p>
            <p>
                <label for="setting-value">Value *</label><br>
                <input type="text" id="setting-value" name="setting_value" maxlength="255" required>
            </p>
            <p><button type="submit" name="action" value="save_setting">Save Setting</button></p>
        </form>
    </section>

    <section>
        <h2>Support messages</h2>

        <table>
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($messages) === 0): ?>
                    <tr><td colspan="4">No support messages.</td></tr>
                <?php endif; ?>

                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($m['full_name']); ?>
                            <br><small><?php echo htmlspecialchars($m['email']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($m['subject']); ?></td>
                        <td><?php echo htmlspecialchars($m['message_text']); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($m['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Reset a user's password</h2>
        <p>For "Password reset request" messages: give the user a temporary password, then tell them to change it on their Reset Password page.</p>

        <form action="admin-settings.php" method="post">
            <p>
                <label for="user-email">User's email *</label><br>
                <input type="email" id="user-email" name="user_email" required>
            </p>
            <p>
                <label for="temp-password">Temporary password *</label><br>
                <input type="password" id="temp-password" name="temp_password" minlength="8"
                       autocomplete="new-password" required>
            </p>
            <p><button type="submit" name="action" value="reset_password">Set Password</button></p>
        </form>
    </section>

    <section>
        <h2>Users</h2>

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
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><?php echo ucfirst($u['role']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
