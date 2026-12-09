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