<?php
session_start();
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */

// Already signed in? Skip the login page
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = $_COOKIE['remember_email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find the user by email
    $stmt = mysqli_prepare($conn, 'SELECT user_id, password_hash FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Check the password
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['last'] = time();

        // Remember-my-email cookie (never the password)
        if (isset($_POST['remember'])) {
            setcookie('remember_email', $email, [
                    'expires' => time() + 86400 * 30,
                    'path' => '/',
                    'httponly' => true,
            ]);
        } else {
            setcookie('remember_email', '', time() - 3600, '/');
        }

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Incorrect email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Login</h1>
    <p>Sign in to see your projects.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <p>
            <label for="email">Email *</label><br>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </p>

        <p>
            <label for="password">Password *</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <input type="checkbox" id="remember" name="remember"
                    <?php if (isset($_COOKIE['remember_email'])) echo 'checked'; ?>>
            <label for="remember">Remember my email</label>
        </p>

        <hr>
        <p>* Required field</p>
        <p><button type="submit">Login</button></p>
    </form>

    <p><a href="forgot-password.php">Forgot your password?</a></p>
    <p>Don't have an account? <a href="register.php">Register</a></p>
</main>

<?php include 'footer.php'; ?>

</body>
</html>