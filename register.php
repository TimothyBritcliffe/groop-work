<?php
session_start();
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */

// Already signed in? Skip the register page
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Is the email already used?
    $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $taken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter your name and a valid email.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'The passwords do not match.';
    } elseif ($taken) {
        $error = 'That email is already registered.';
    } else {
        // Save the user with a hashed password
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn,
                'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
        mysqli_stmt_execute($stmt);

        // They created their own account, so created_by = their own ID
        $id = mysqli_insert_id($conn);
        $stmt = mysqli_prepare($conn, 'UPDATE users SET created_by = ? WHERE user_id = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $id, $id);
        mysqli_stmt_execute($stmt);

        header('Location: login.php?registered=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Register</h1>
    <p>Create a free account to start working with your group.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="register.php" method="post">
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

        <p>
            <label for="password">Password *</label><br>
            <input type="password" id="password" name="password" minlength="8" required>
            <br><small>Use at least 8 characters.</small>
        </p>

        <p>
            <label for="confirm-password">Confirm password *</label><br>
            <input type="password" id="confirm-password" name="confirm_password" minlength="8" required>
        </p>

        <hr>
        <p>* Required field</p>
        <p><button type="submit">Register</button></p>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</main>

<?php include 'footer.php'; ?>

</body>
</html>