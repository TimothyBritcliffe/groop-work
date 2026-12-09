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