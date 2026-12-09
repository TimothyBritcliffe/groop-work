1. Details about how you developed the application.
2. Database Structure details.
3. Structure of the webpages. 
4. Tools and languages used in the application. 
5. Required tools and setup of deploy the application.

# GroopWork
GroopWork is a group management platform. Create a project, add groupmates, share tasks, links, files, and calendar events in one place.

## How we Developed it
We leaned heavily on our part one proposal. Phase 2 was a prototype but was very overzealous for the scope of this project. We built the HTML/CSS pages first and then created the database schema and the PHP backend surrounding it. We used Google Drive for file sharing initially which is why most of the content here is a massive dump. It was tested locally on TRU computers and between TRU computers to simulate interacting with a Project with multiple members. 

## Database Structure
The database is called `groop_work` and has the following 10 tables (with the following features):
- users - user_id, full_name, email, password_hash, role
- admin_settings - setting_id, setting_name, setting_value
- projects - project_id, project_name, description, due_date, status
- project_members - member_id, project_id, user_id, member_role
- tasks - task_id, project_id, assigned_to, task_name, description, due_date, status
- task_comments - comment_id, task_id, comment_text
- calendar_events - event_id, project_id, event_title, event_start
- notifications - notification_id, user_id, message, is_read
- project_links - link_id, project_id, link_title, link_url
- support_messages - message_id, subject, message_text

schema.sql holds the full schema used

## Structure of the Pages

- home.php - landing page, How it Works, FAQ
- login.php - log in
- register.php - create an account
- forgot-password.php - reset password
- reset-password.php - set a new password
- dashboard.php - your projects and tasks
- projects.php - list of projects
- create-project.php - create a project
- group-dashboard.php - one project, with tasks, links, events and members
- tasks.php - add and list tasks
- members.php - add and list members
- my-calendar.php - calendar with events from your projects
- profile-edit.php - edit your profile
- account.php - account settings
- admin-settings.php - admin settings
- notifications.php - all notifications
- header.php / footer.php - shared header and footer
- db.php - database connection
- auth-check.php - session check for protected pages
- logout.php - log out (ends session)

## Tools and Languages
- HTML and CSS
- PHP
- MySQL
- XAMPP (Apache and phpMyAdmin)
- Google Drive for code sharing
- GitHub for showcase
- PHPStorm for development (IDE)

## Installation and Setup
The setup for this project is very simple:
1. Install XAMPP and start Apache and MySQL.
2. Copy this project folder into `C:/xampp/htdocs/groop-work`.
3. Open phpMyAdmin, import `schema.sql` to create the `groop_work` database.
4. Check `db.php` uses host `localhost`, user `root`, no password, database `groop_work`.
5. Open `http://localhost/groop-work/home.php` in your browser.
6. Register an account, then log in.
