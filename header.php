<!-- Header for when a user is signed in -->
<?php
if (session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<?php
// Notifications for the dropdown (only when signed in)
$notes = [];
$unreadCount = 0;
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/db.php';

    // The 5 newest notifications
    $noteStmt = mysqli_prepare($conn,
        'SELECT notification_id, message, is_read, created_at
         FROM notifications
         WHERE user_id = ?
         ORDER BY created_at DESC
         LIMIT 5');
    mysqli_stmt_bind_param($noteStmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($noteStmt);
    $notes = mysqli_fetch_all(mysqli_stmt_get_result($noteStmt), MYSQLI_ASSOC);

    // How many are unread
    $noteStmt = mysqli_prepare($conn,
        'SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0');
    mysqli_stmt_bind_param($noteStmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($noteStmt);
    $unreadCount = mysqli_fetch_assoc(mysqli_stmt_get_result($noteStmt))['total'];
}
?>
<header class="header-seg">
    <div>
        <a href="home.php"><h1>GroopWork</h1></a>
        <nav>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php"><h2>Dashboard</h2></a></li>
                <li><a href="projects.php"><h2>Projects</h2></a></li>
                <li><a href="my-calendar.php"><h2>Calendar</h2></a></li>
                <li><a href="profile-edit.php"><h2>Profile</h2></a></li>
                <li class="notif">
                    <details>
                        <summary>
                            Notifications
                            <?php if ($unreadCount > 0): ?>
                                <span class="notif-count"><?php echo $unreadCount; ?></span>
                            <?php endif; ?>
                        </summary>

                        <section class="notif-menu">
                            <h3>Notifications</h3>

                            <?php if (count($notes) === 0): ?>
                                <p>You have no notifications.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($notes as $note): ?>
                                        <li class="<?php echo $note['is_read'] ? '' : 'unread'; ?>">
                                            <?php echo htmlspecialchars($note['message']); ?>
                                            <br><small><?php echo date('M j, g:i A', strtotime($note['created_at'])); ?></small>
                                            <br><a href="notifications.php#n<?php echo $note['notification_id']; ?>">View full notification</a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <a class="notif-all" href="notifications.php">See all</a>
                        </section>
                    </details>
                </li>
                <?php else: ?>
                <li><a href="login.php"><h2>Login</h2></a></li>
                <li><a href="register.php"><h2>Register</h2></a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>