<!DOCTYPE html>
<html lang="en">
<head>
    <title>Members - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <p><a href="group-dashboard.php?id=<?php echo $projectId; ?>">Back to Group Dashboard</a></p>

    <h1><?php echo htmlspecialchars($project['project_name']); ?>: Members</h1>
    <p>See who is in this project and add new members.</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['added'])): ?>
        <p>Member added.</p>
    <?php endif; ?>

    <section>
        <h2>Members</h2>

        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($m['email']); ?></td>
                    <td><?php echo ucfirst($m['member_role']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($m['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Add a member</h2>
        <p>They need a GroopWork account first.</p>

        <form action="members.php?id=<?php echo $projectId; ?>" method="post">
            <p>
                <label for="member-email">Member's email *</label><br>
                <input type="email" id="member-email" name="member_email" required>
            </p>

            <hr>
            <p>* Required field</p>
            <p>
                <a href="group-dashboard.php?id=<?php echo $projectId; ?>">Cancel</a>
                <button type="submit" name="action" value="add">Add Member</button>
            </p>
        </form>
    </section>

    <?php if ($project['member_role'] !== 'owner'): ?>
        <section>
            <h2>Leave this project</h2>
            <p>Your tasks will stay in the project.</p>

            <form action="members.php?id=<?php echo $projectId; ?>" method="post">
                <p><button type="submit" name="action" value="leave">Leave Project</button></p>
            </form>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
