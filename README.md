# Task Manager

UFAZ Backend Web Programming final project. Milestone 2 delivers three read-only pages for a single user. The dashboard shows non-archived totals, upcoming deadlines and recent tasks. The task list supports category and status filters. Details include tags, subtasks and status history.

## Run locally on Windows

1. Keep the checkout outside htdocs. Start MySQL in the XAMPP Control Panel. The PHP development server works independently of Apache.
2. From PowerShell in the repository root, verify PHP 8.2 and PDO MySQL.

   ```powershell
   C:\xampp\php\php.exe -v
   C:\xampp\php\php.exe -m | Select-String pdo_mysql
   ```

3. Reuse the populated backend_task_manager_dev database. Only for a new installation with an empty database, follow the [import guide](docs/database_design.md).
4. If app/config/database.php is absent, copy app/config/database.example.php to that path and supply the local connection settings. Keep database.php private and untracked.
5. Start the server from the repository root.

   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
   ```

6. Open the [dashboard](http://127.0.0.1:8000/), [task list](http://127.0.0.1:8000/tasks.php) or [sample details](http://127.0.0.1:8000/task.php?id=1). Stop a foreground server with Ctrl+C.

Use public/ as the only document root. The built-in server stores sessions under ignored tmp/sessions/ and needs write access there. Other PHP hosts use their configured session storage. The application uses Asia/Baku and sets the database session offset at connection time. If a request fails, inspect the PHP error log and check the local configuration.

## Architecture

- app/config/ holds connection settings. app/includes/bootstrap.php starts the session and shares one PDO connection per request.
- app/classes/ contains typed entities, Database and the two repositories. SQL reads and PHP calculations supply the pages.
- app/templates/ holds the shared shell and tag markup. public/ contains three PHP pages and responsive vanilla CSS with Flexbox and Grid.
- sql/ contains schema, seed, report and test scripts. Frontend/ and Database/ preserve earlier submissions.

Alwaysdata deployment will require a private configuration with provider credentials, HTTPS, a restricted web root and access controls because the application has no login. Chart.js and write operations remain future work.

Read the [requirements](docs/requirements.md), [coursework analysis](docs/database_analysis.md), [roadmap](docs/roadmap.md) and [course coverage](docs/course_coverage.md).
