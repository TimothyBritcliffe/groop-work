<!-- Header for when a user is signed in -->
<header class="header-seg">
    <div>
        <a href="home.php"><h1>GroopWork</h1></a>
        <nav>
            <ul>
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
            </ul>
        </nav>
    </div>
</header>