<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];

// Mark all as read (from this page or the dropdown's check mark)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mark_read') {
    $stmt = mysqli_prepare($conn, 'UPDATE notifications SET is_read = 1 WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $me);
    mysqli_stmt_execute($stmt);

    // Go back to the page they were on, but only a page on this site
    $return = $_POST['return'] ?? '';
    if (!preg_match('#^/[^/]#', $return)) {
        $return = 'notifications.php';
    }
    header('Location: ' . $return);
    exit;
}

// All of this user's notifications, newest first, with who caused them
$stmt = mysqli_prepare($conn,
    'SELECT n.notification_id, n.message, n.is_read, n.created_at, u.full_name
     FROM notifications n
     INNER JOIN users u ON u.user_id = n.created_by
     WHERE n.user_id = ?
     ORDER BY n.created_at DESC');
mysqli_stmt_bind_param($stmt, 'i', $me);
mysqli_stmt_execute($stmt);
$notifications = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$unread = count(array_filter($notifications, fn($n) => !$n['is_read']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Notifications - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Notifications</h1>
    <p>You have <?php echo $unread; ?> unread notification<?php echo $unread === 1 ? '' : 's'; ?>.</p>

    <?php if ($unread > 0): ?>
        <form action="notifications.php" method="post">
            <button type="submit" name="action" value="mark_read">Mark all as read</button>
        </form>
    <?php endif; ?>
    <hr>

    <?php if (count($notifications) === 0): ?>
        <p>You have no notifications yet.</p>
    <?php else: ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Message</th>
                    <th>From</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $n): ?>
                    <tr id="n<?php echo $n['notification_id']; ?>"
                        class="<?php echo $n['is_read'] ? '' : 'unread'; ?>">
                        <td><?php echo htmlspecialchars($n['message']); ?></td>
                        <td><?php echo htmlspecialchars($n['full_name']); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($n['created_at'])); ?></td>
                        <td><?php echo $n['is_read'] ? 'Read' : 'New'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
