# Task Manager

UFAZ Backend Web Programming final project. The goal is to combine the earlier browser-based Task Manager and relational database coursework into a single-user application without authentication.

**Milestone 1 is complete.** The database is ready for local development. PHP pages are planned for Milestone 2.

## Planned stack

PHP 8.2, sessions, PDO MySQL, MySQL or MariaDB, Apache via XAMPP, semantic HTML5, vanilla CSS with Flexbox and Grid, and Chart.js for presentation. PHP and SQL will handle application logic. Alwaysdata is the eventual deployment target.

## Local development on Windows

1. Keep the checkout outside the default Apache web root. If needed, manually install XAMPP with PHP 8.2, Apache and MariaDB. No package manager is required for this milestone.
2. Verify the local binaries and PDO driver in PowerShell. Adjust the installation root if needed.

   ```powershell
   & 'C:\xampp\php\php.exe' -v
   & 'C:\xampp\php\php.exe' -m | Select-String 'pdo_mysql'
   & 'C:\xampp\mysql\bin\mysql.exe' --version
   & 'C:\xampp\apache\bin\httpd.exe' -v
   ```

3. Start Apache and MySQL from the XAMPP Control Panel. The client version check alone does not confirm a running server. To test a connection, run `& 'C:\xampp\mysql\bin\mysql.exe' -u root -p -e 'SELECT VERSION()'` with the appropriate local administrator account.
4. For future development, configure a local Apache virtual host with its DocumentRoot and matching Directory set to the absolute path of public/. Restrict access to localhost and disable directory listing. Restart Apache after configuration. The empty root has no homepage yet.
5. Follow the [database import guide](docs/database_design.md) for a fresh installation. Keep local credentials in app/config/local.php.

## Repository guide

- Frontend/ and Database/ preserve the original submissions.
- app/ separates private configuration, classes, shared includes and templates.
- public/ will contain pages, actions and CSS, JavaScript and image assets.
- sql/ contains schema, seed, report and verification scripts.

Read the [requirements](docs/requirements.md), [coursework analysis](docs/database_analysis.md), [roadmap](docs/roadmap.md) and [course coverage](docs/course_coverage.md). Development conventions are in [AGENTS.md](AGENTS.md).
