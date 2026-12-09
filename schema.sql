CREATE DATABASE IF NOT EXISTS groop_work
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE groop_work;

-- 1. Users (common table)
-- created_by is NULL only for a moment: register.php sets it to the new user's own ID.
CREATE TABLE users (
                       user_id       INT AUTO_INCREMENT PRIMARY KEY,
                       full_name     VARCHAR(100) NOT NULL,
                       email         VARCHAR(150) NOT NULL UNIQUE,
                       password_hash VARCHAR(255) NOT NULL,
                       role          ENUM('student','admin') NOT NULL DEFAULT 'student',
                       created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                       created_by    INT NULL,
                       FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 2. Admin settings (common table)
CREATE TABLE admin_settings (
                                setting_id    INT AUTO_INCREMENT PRIMARY KEY,
                                setting_name  VARCHAR(100) NOT NULL UNIQUE,
                                setting_value VARCHAR(255) NOT NULL,
                                created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                created_by    INT NOT NULL,
                                FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 3. Projects
CREATE TABLE projects (
                          project_id   INT AUTO_INCREMENT PRIMARY KEY,
                          project_name VARCHAR(150) NOT NULL,
                          description  TEXT,
                          due_date     DATE NOT NULL,
                          status       ENUM('active','completed') NOT NULL DEFAULT 'active',
                          created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          created_by   INT NOT NULL,
                          FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 4. Project members (who belongs to which project)
CREATE TABLE project_members (
                                 member_id   INT AUTO_INCREMENT PRIMARY KEY,
                                 project_id  INT NOT NULL,
                                 user_id     INT NOT NULL,
                                 member_role ENUM('owner','member') NOT NULL DEFAULT 'member',
                                 created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                 created_by  INT NOT NULL,
                                 UNIQUE (project_id, user_id),
                                 FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
                                 FOREIGN KEY (user_id)    REFERENCES users(user_id),
                                 FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 5. Tasks
CREATE TABLE tasks (
                       task_id     INT AUTO_INCREMENT PRIMARY KEY,
                       project_id  INT NOT NULL,
                       assigned_to INT NULL,
                       task_name   VARCHAR(150) NOT NULL,
                       description TEXT,
                       due_date    DATE NULL,
                       status      ENUM('todo','in_progress','done') NOT NULL DEFAULT 'todo',
                       created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                       created_by  INT NOT NULL,
                       FOREIGN KEY (project_id)  REFERENCES projects(project_id) ON DELETE CASCADE,
                       FOREIGN KEY (assigned_to) REFERENCES users(user_id),
                       FOREIGN KEY (created_by)  REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 6. Task comments
CREATE TABLE task_comments (
                               comment_id   INT AUTO_INCREMENT PRIMARY KEY,
                               task_id      INT NOT NULL,
                               comment_text TEXT NOT NULL,
                               created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               created_by   INT NOT NULL,
                               FOREIGN KEY (task_id)    REFERENCES tasks(task_id) ON DELETE CASCADE,
                               FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 7. Calendar events (belong to a project)
CREATE TABLE calendar_events (
                                 event_id    INT AUTO_INCREMENT PRIMARY KEY,
                                 project_id  INT NOT NULL,
                                 event_title VARCHAR(150) NOT NULL,
                                 event_start DATETIME NOT NULL,
                                 created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                 created_by  INT NOT NULL,
                                 FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
                                 FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 8. Notifications (user_id = who receives it)
CREATE TABLE notifications (
                               notification_id INT AUTO_INCREMENT PRIMARY KEY,
                               user_id         INT NOT NULL,
                               message         VARCHAR(255) NOT NULL,
                               is_read         TINYINT(1) NOT NULL DEFAULT 0,
                               created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               created_by      INT NOT NULL,
                               FOREIGN KEY (user_id)    REFERENCES users(user_id),
                               FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 9. Project links (shared documents, repos, slides)
CREATE TABLE project_links (
                               link_id    INT AUTO_INCREMENT PRIMARY KEY,
                               project_id INT NOT NULL,
                               link_title VARCHAR(150) NOT NULL,
                               link_url   VARCHAR(500) NOT NULL,
                               created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               created_by INT NOT NULL,
                               FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
                               FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 10. Support messages (contact form for signed-in users)
CREATE TABLE support_messages (
                                  message_id   INT AUTO_INCREMENT PRIMARY KEY,
                                  subject      VARCHAR(150) NOT NULL,
                                  message_text TEXT NOT NULL,
                                  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                  created_by   INT NOT NULL,
                                  FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;
