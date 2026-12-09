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

// Save the changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

        header('Location: profile-edit.php?saved=1');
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
            <a href="account.php">Cancel</a>
            <button type="submit">Save changes</button>
        </p>
    </form>

    <section>
        <h2>Password</h2>
        <p><a href="reset-password.php">Reset your password</a></p>
    </section>
    <section>
        <h2>Account Settings</h2>
        <p><a href="account.php">Go to Account Settings</a></p>
    </section>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
