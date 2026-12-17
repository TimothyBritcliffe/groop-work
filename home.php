<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home - GroopWork</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body class="home-page">

<!-- header import -->
<?php include 'header.php'; ?>

<!-- page content -->
<main>
    <h1>Plan group projects without the chaos</h1>
    <p>Create a project, add your group, and share tasks, links and a calendar in one place.</p>

    <ul>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="projects.php">My projects</a></li>
            <li><a href="my-calendar.php">My calendar</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>

    <section>
        <p>Have you ever worked in a group project where the group management was more complicated than the actual work? Chasing people for updates, digging through chat threads to find a decision, wondering who's doing what and whether it's actually getting done — the project itself was the easy part. GroopWork was built to fix that. It gives your group one place for tasks, deadlines, meetings, and updates, so everyone can see what's happening without the endless "wait, who was doing this?" messages. Less time managing the group, more time actually finishing the project.</p>
    </section>

    <section>
        <h2>How it Works</h2>
        <details>
            <summary>1. Sign up and log in</summary>
            <p>Create a free account with your name, email, and password. Log in whenever you need to check your projects.</p>
        </details>
        <details>
            <summary>2. Create a project and add your group</summary>
            <p>Make a new project, give it a name and description, then add your group members by their email.</p>
        </details>

        <details>
            <summary>3. Work together in one place</summary>
            <p>Add tasks, share links, and add events to the calendar. Everyone in the project sees the same thing, so nothing gets lost in group chats.</p>
        </details>
    </section>

    <section>
        <h2>FAQ</h2>
        <details>
            <summary>Is GroopWork free?</summary>
            <p>Yes, GroopWork is free for students to use for their group projects.</p>
        </details>

        <details>
            <summary>Do I need an account to use it?</summary>
            <p>Yes, you need to sign up and log in to create projects and see your groups.</p>
        </details>

        <details>
            <summary>Can I upload files?</summary>
            <p>Yes, you can upload files to a project and share them with your group.</p>
        </details>

        <details>
            <summary>What happens if someone leaves a group?</summary>
            <p>A group member can leave a project, or the project owner can remove them. Their tasks stay in the project so nothing is lost.</p>
        </details>
    </section>

</main>
<!-- footer import -->
<?php include 'footer.php'; ?>

</body>
</html>
