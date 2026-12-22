# Task Manager

[Open Task Manager on Alwaysdata](https://mikayilguliyev.alwaysdata.net/taskmanager/)

Task Manager is my final project for Web Programming II at UFAZ. You can plan tasks, track deadlines and switch between a list, a Kanban board and a calendar. The live demo is shared, so please use a test task of your own when trying out edits or deletions.

## Organize, find and report on tasks

- [Categories](https://mikayilguliyev.alwaysdata.net/taskmanager/categories.php) and [Tags](https://mikayilguliyev.alwaysdata.net/taskmanager/tags.php) support custom names and optional colors. Expand Edit to rename or delete. Reassign every task before deleting its category, including archived tasks. Deleting a tag removes its links only.
- [All tasks](https://mikayilguliyev.alwaysdata.net/taskmanager/tasks.php) searches literal text in titles and descriptions. Open **More filters** for priority, difficulty, tag, inclusive due dates, sorting and page size. Inline saves retain the applied filters.
- Switch between List and [Board](https://mikayilguliyev.alwaysdata.net/taskmanager/board.php) to carry category and priority filters across views. The board includes every matching non-archived task. Choose Start, Complete or Reopen for a quick change, or expand Move to select another status. Expand Cancelled below the columns to see cancelled tasks.
- [Today](https://mikayilguliyev.alwaysdata.net/taskmanager/today.php) groups open deadlines and separately lists work in progress. An in-progress task may also appear in a deadline group. Today looks ahead seven days and the dashboard looks ahead fourteen.
- [Calendar](https://mikayilguliyev.alwaysdata.net/taskmanager/calendar.php) groups non-archived tasks by due date. Select + on a day to prefill the deadline. Selecting a past day moves the default planned start back to that day.
- [Statistics](https://mikayilguliyev.alwaysdata.net/taskmanager/statistics.php) filters non-archived tasks by inclusive creation dates and classification. Expand **View data** to read a chart's values without JavaScript. Press Apply filters before Export CSV or printing with Ctrl+P. Each CSV row represents one matching task. The print view uses the tables and applied filters.

Completion divides currently completed tasks by all matching tasks, including cancelled ones. Average time uses elapsed hours from creation to completion. Early means the completion date strictly precedes the deadline. Monthly groups use actual completion timestamps. Reopening removes a task from those groups. Tag popularity counts individual associations, so its counts can sum to more than the number of tasks.

## Try the task lifecycle

1. Open [New Task](https://mikayilguliyev.alwaysdata.net/taskmanager/create_task.php), enter a title and select two tags. Save the task.
2. Edit the task, change one tag and add a due date. Try a deadline before the start date to see validation feedback.
3. Add a subtask and complete it. Check that progress reaches 100% while the parent stays Pending.
4. Use the status selector on the list or detail page, then press Save. Check history and completion time. A status filter may hide the changed task.
5. Archive the task and restore it from [Archive](https://mikayilguliyev.alwaysdata.net/taskmanager/archive.php). Use Delete task and confirm only on your temporary record.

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
- app/classes/ contains typed entities, Database and repositories for tasks, classifications, calendar and statistics. TaskRepository handles transactional writes, including status history and task-tag associations.
- app/templates/ holds shared navigation, forms and page markup. public/ contains PHP pages, POST handlers in actions/ and responsive vanilla CSS with Flexbox and Grid.
- sql/ contains schema, seed, report and test scripts. Frontend/ and Database/ preserve earlier submissions.

Chart.js 4.4.9 is bundled locally under public/assets/js/ with its [MIT license](public/assets/js/chart.LICENSE.md). PHP supplies all data and tables. Disabling JavaScript removes only the charts.

For deployment, serve only `public/` over HTTPS and keep database credentials in `app/config/database.php`. The application has no login, so use hosting-level access controls for private data.

Read the [requirements](docs/requirements.md), [coursework analysis](docs/database_analysis.md) and [database design](docs/database_design.md).
