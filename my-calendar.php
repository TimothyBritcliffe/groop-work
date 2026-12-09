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

        <table border="1">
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
