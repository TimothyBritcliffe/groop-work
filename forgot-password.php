<?php
session_start();
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */

// Signed-in users can change their password on the reset page
if (isset($_SESSION['user_id'])) {
    header('Location: reset-password.php');
    exit;
}

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else {
        // Find the account
        $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // Save a request for the admin, only if the account exists
        if ($user) {
            $subject = 'Password reset request';
            $text = 'This user asked for help resetting their password.';
            $stmt = mysqli_prepare($conn,
                    'INSERT INTO support_messages (subject, message_text, created_by) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssi', $subject, $text, $user['user_id']);
            mysqli_stmt_execute($stmt);
        }

        // Same message either way, so nobody can check which emails have accounts
        $sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Forgot your password?</h1>

    <?php if ($sent): ?>

        <p>If that email has a GroopWork account, your request has been sent to an admin, who will help you reset your password.</p>
        <p><a href="login.php">Back to Login</a></p>

    <?php else: ?>

        <p>Enter the email you signed up with, and we'll ask an admin to help you reset your password.</p>
        <hr>

        <?php if ($error): ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="forgot-password.php" method="post">
            <p>
                <label for="email">Email *</label><br>
                <input type="email" id="email" name="email" autocomplete="email" required>
            </p>

            <hr>
            <p>* Required field</p>
            <p>
                <a href="login.php">Back to Login</a>
                <button type="submit">Send Request</button>
            </p>
        </form>

        <p>Remembered it? <a href="login.php">Login</a></p>

    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
