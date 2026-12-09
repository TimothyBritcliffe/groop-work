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
