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
