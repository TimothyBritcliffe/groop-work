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
