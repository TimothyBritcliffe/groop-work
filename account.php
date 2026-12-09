<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Account - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>My Account</h1>
    <p>Your details and settings</p>
    <hr>

    <section>
        <h2>Account details</h2>
        <dl>
            <dt>Full name</dt>
            <dd><?php echo htmlspecialchars($user['full_name']); ?></dd>

            <dt>Email</dt>
            <dd><?php echo htmlspecialchars($user['email']); ?></dd>

            <dt>Account type</dt>
            <dd><?php echo ucfirst($user['role']); ?></dd>

            <dt>Member since</dt>
            <dd><?php echo date('F j, Y', strtotime($user['created_at'])); ?></dd>

            <dt>Projects</dt>
            <dd><?php echo $projectCount; ?></dd>
        </dl>
        <p><a href="profile-edit.php">Edit profile</a></p>
    </section>

    <section>
        <h2>Security</h2>
        <p><a href="reset-password.php">Reset password</a></p>
        <p><a href="logout.php">Log out</a></p>
    </section>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
