<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Get the saved password hash
    $stmt = mysqli_prepare($conn, 'SELECT password_hash FROM users WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $me);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$user || !password_verify($current, $user['password_hash'])) {
        $error = 'Your current password is incorrect.';
    } elseif (strlen($new) < 8) {
        $error = 'Your new password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $error = 'The new passwords do not match.';
    } else {
        // Hash and save the new password
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'UPDATE users SET password_hash = ? WHERE user_id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $hash, $me);
        mysqli_stmt_execute($stmt);

        session_regenerate_id(true);
        header('Location: reset-password.php?saved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Reset your password</h1>
    <p>Enter your current password, then choose a new one.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['saved'])): ?>
        <p>Your password was changed.</p>
    <?php endif; ?>

    <form action="reset-password.php" method="post">
        <p>
            <label for="current-password">Current password *</label><br>
            <input type="password" id="current-password" name="current_password"
                   autocomplete="current-password" required>
        </p>

        <p>
            <label for="new-password">New password *</label><br>
            <input type="password" id="new-password" name="new_password"
                   minlength="8" autocomplete="new-password" required>
            <br><small>Use at least 8 characters.</small>
        </p>

        <p>
            <label for="confirm-password">Confirm new password *</label><br>
            <input type="password" id="confirm-password" name="confirm_password"
                   minlength="8" autocomplete="new-password" required>
        </p>

        <hr>
        <p>* Required field</p>
        <p>
            <a href="account.php">Cancel</a>
            <button type="submit">Reset password</button>
        </p>
    </form>
</main>

<?php include 'footer.php'; ?>

</body>
</html>

