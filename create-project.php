<?php
require __DIR__ . '/auth-check.php';
require_once __DIR__ . '/db.php';
/** @var mysqli $conn */
$me = $_SESSION['user_id'];
$error = '';
$name = '';
$description = '';
$dueDate = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['project_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dueDate = $_POST['due_date'] ?? '';

    if ($name === '' || $dueDate === '') {
        $error = 'Please enter a project name and due date.';
    } else {
        // Save the project
        $stmt = mysqli_prepare($conn,
                'INSERT INTO projects (project_name, description, due_date, created_by) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sssi', $name, $description, $dueDate, $me);
        mysqli_stmt_execute($stmt);
        $projectId = mysqli_insert_id($conn);

        // Make the creator its first member
        $stmt = mysqli_prepare($conn,
                "INSERT INTO project_members (project_id, user_id, member_role, created_by) VALUES (?, ?, 'owner', ?)");
        mysqli_stmt_bind_param($stmt, 'iii', $projectId, $me, $me);
        mysqli_stmt_execute($stmt);

        header('Location: projects.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Project - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main>
    <h1>Create Project</h1>
    <hr>

    <section>
        <h2>Project Details</h2>
        <p>Tell us about your project</p>

        <?php if ($error): ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="create-project.php" method="post">
            <p>
                <label for="project-name">Project Name *</label><br>
                <input type="text" id="project-name" name="project_name" maxlength="150"
                       value="<?php echo htmlspecialchars($name); ?>" required>
            </p>

            <p>
                <label for="description">Description (optional)</label><br>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
            </p>

            <p>
                <label for="due-date">Due date *</label><br>
                <input type="date" id="due-date" name="due_date"
                       value="<?php echo htmlspecialchars($dueDate); ?>" required>
            </p>

            <hr>
            <p>* Required field</p>

            <p>
                <a href="projects.php">Cancel</a>
                <button type="submit">Add Project</button>
            </p>
        </form>
    </section>

    <aside>
        <h3>Tips</h3>
        <p>Use a name your whole group will recognize.</p>
        <p>Add your group members after the project is created.</p>
    </aside>
</main>

<?php include 'footer.php'; ?>


</body>
</html>
