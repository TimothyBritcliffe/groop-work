<!DOCTYPE html>
<html>
<head>
    <title>GroopWork</title>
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

