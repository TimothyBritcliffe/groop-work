<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';

// The user's projects, for the dropdown
$stmt = mysqli_prepare($conn,
        'SELECT p.project_id, p.project_name
     FROM projects p
     INNER JOIN project_members m ON m.project_id = p.project_id
     WHERE m.user_id = ?
     ORDER BY p.project_name');
mysqli_stmt_bind_param($stmt, 'i', $me);
mysqli_stmt_execute($stmt);
$projects = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = (int) ($_POST['project_id'] ?? 0);
    $title = trim($_POST['event_title'] ?? '');
    $start = DateTime::createFromFormat('Y-m-d\TH:i', $_POST['event_start'] ?? '');

    // Make sure the chosen project is one of theirs
    $isMember = in_array($projectId, array_column($projects, 'project_id'));

    if ($title === '' || !$start) {
        $error = 'Please enter an event name, date and time.';
    } elseif (!$isMember) {
        $error = 'Please choose one of your projects.';
    } else {
        $startText = $start->format('Y-m-d H:i:s');
        $stmt = mysqli_prepare($conn,
                'INSERT INTO calendar_events (project_id, event_title, event_start, created_by)
             VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'issi', $projectId, $title, $startText, $me);
        mysqli_stmt_execute($stmt);

        // Go to the month of the new event
        header('Location: my-calendar.php?added=1&month=' . $start->format('n') . '&year=' . $start->format('Y'));
        exit;
    }
}

// ---------- THE CALENDAR ----------

// Which month to show: from the URL, or this month
$month = (int) ($_GET['month'] ?? date('n'));
$year  = (int) ($_GET['year'] ?? date('Y'));
if ($month < 1 || $month > 12 || $year < 2000 || $year > 2100) {
    $month = (int) date('n');
    $year  = (int) date('Y');
}

$firstDay    = mktime(0, 0, 0, $month, 1, $year);  // timestamp of the 1st
$daysInMonth = (int) date('t', $firstDay);          // 28 to 31
$startBlank  = (int) date('w', $firstDay);          // 0 = Sunday ... 6 = Saturday
$monthName   = date('F Y', $firstDay);              // e.g. December 2026

// Previous and next month (mktime fixes month 0 and month 13 for us)
$prev = mktime(0, 0, 0, $month - 1, 1, $year);
$next = mktime(0, 0, 0, $month + 1, 1, $year);

// Get this month's events
$from = date('Y-m-d 00:00:00', $firstDay);
$to   = date('Y-m-d 00:00:00', $next);
$stmt = mysqli_prepare($conn,
        'SELECT e.event_title, e.event_start, p.project_name
     FROM calendar_events e
     INNER JOIN projects p ON p.project_id = e.project_id
     INNER JOIN project_members m ON m.project_id = e.project_id
     WHERE m.user_id = ? AND e.event_start >= ? AND e.event_start < ?
     ORDER BY e.event_start');
mysqli_stmt_bind_param($stmt, 'iss', $me, $from, $to);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Put the events in an array by day: $eventsByDay[14] = [event, event]
$eventsByDay = [];
while ($row = mysqli_fetch_assoc($result)) {
    $day = (int) date('j', strtotime($row['event_start']));
    $eventsByDay[$day][] = $row;
}

// Is today in this month? Then remember which day it is
$today = (date('n') == $month && date('Y') == $year) ? (int) date('j') : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Calendar - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>My Calendar</h1>
    <p>Events from all your projects</p>
    <hr>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php elseif (isset($_GET['added'])): ?>
        <p>Event added.</p>
    <?php endif; ?>

    <section>
        <h2><?php echo $monthName; ?></h2>
        <p>
            <a href="my-calendar.php?month=<?php echo date('n', $prev); ?>&year=<?php echo date('Y', $prev); ?>">&laquo; Previous</a> |
            <a href="my-calendar.php">Today</a> |
            <a href="my-calendar.php?month=<?php echo date('n', $next); ?>&year=<?php echo date('Y', $next); ?>">Next &raquo;</a>
        </p>

        <table class="calendar">
            <thead>
                <tr>
                    <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                <?php
                // Empty boxes before the 1st
                for ($i = 0; $i < $startBlank; $i++) {
                    echo '<td></td>';
                }

                // One box per day
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    echo '<td>';

                    // Day number, in bold if it's today
                    if ($day === $today) {
                        echo '<strong>' . $day . ' (today)</strong>';
                    } else {
                        echo $day;
                    }

                    // That day's events
                    foreach ($eventsByDay[$day] ?? [] as $e) {
                        echo '<br><small>' . date('g:i A', strtotime($e['event_start'])) . ' '
                            . htmlspecialchars($e['event_title'])
                            . ' (' . htmlspecialchars($e['project_name']) . ')</small>';
                    }

                    echo '</td>';

                    // After Saturday, start a new row
                    if (($day + $startBlank) % 7 === 0 && $day < $daysInMonth) {
                        echo '</tr><tr>';
                    }
                }

                // Empty boxes after the last day, to finish the row
                $endBlank = (7 - ($daysInMonth + $startBlank) % 7) % 7;
                for ($i = 0; $i < $endBlank; $i++) {
                    echo '<td></td>';
                }
                ?>
                </tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Add an event</h2>

        <?php if (count($projects) === 0): ?>
            <p>You need a project before you can add events.
                <a href="create-project.php">Create a project</a></p>
        <?php else: ?>
            <form action="my-calendar.php" method="post">
                <p>
                    <label for="project">Project *</label><br>
                    <select id="project" name="project_id" required>
                        <option value="">Choose a project</option>
                        <?php foreach ($projects as $p): ?>
                            <option value="<?php echo $p['project_id']; ?>">
                                <?php echo htmlspecialchars($p['project_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="event-title">Event name *</label><br>
                    <input type="text" id="event-title" name="event_title" maxlength="150" required>
                </p>

                <p>
                    <label for="event-start">Date and time *</label><br>
                    <input type="datetime-local" id="event-start" name="event_start" required>
                </p>

                <hr>
                <p>* Required field</p>
                <p><button type="submit">Add Event</button></p>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
