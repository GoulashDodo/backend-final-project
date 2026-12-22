# Task Manager

UFAZ Backend Web Programming final project. Milestone 3 adds task creation, editing, inline status changes, subtasks, archiving, restoration and confirmed permanent deletion to the dashboard and filtered task list.

## Try the task lifecycle

1. Open [New Task](http://127.0.0.1:8000/create_task.php), enter a title and select two tags. Save the task.
2. Edit the task, change one tag and add a due date. Try a deadline before the start date to see validation feedback.
3. Add a subtask and complete it. Check that progress reaches 100% while the parent stays Pending.
4. Use the status selector on the list or detail page, then press Save. Check history and completion time. A status filter may hide the changed task.
5. Archive the task and restore it from [Archive](http://127.0.0.1:8000/archive.php). Use Delete task and confirm only on your temporary record.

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
- app/classes/ contains typed entities, Database and the two repositories. TaskRepository handles transactional writes, including status history and task-tag associations.
- app/templates/ holds shared navigation, forms and page markup. public/ contains PHP pages, POST handlers in actions/ and responsive vanilla CSS with Flexbox and Grid.
- sql/ contains schema, seed, report and test scripts. Frontend/ and Database/ preserve earlier submissions.

Alwaysdata deployment will require a private configuration with provider credentials, HTTPS, a restricted web root and access controls because the application has no login. Chart.js remains future work.

Read the [requirements](docs/requirements.md), [coursework analysis](docs/database_analysis.md), [roadmap](docs/roadmap.md) and [course coverage](docs/course_coverage.md).
