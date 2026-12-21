# Application requirements

One person manages tasks without signing in. MySQL or MariaDB holds persistent data. Pages must support core workflows with JavaScript disabled. The proposed eleven pages exceed the approximate five to six functional pages expected for the defense.

| Page | Observable result |
| --- | --- |
| Dashboard | Show workload totals and upcoming deadlines with links to matching lists |
| Tasks | Search title and description, combine filters, sort and paginate. Change status inline |
| Create | Validate task fields, category, priority, status, difficulty and multiple tags. Preserve input on errors |
| Details | Show classifications, dates, tags, subtasks and chronological status history. Offer confirmed deletion |
| Edit | Save field and tag changes together without duplicate links |
| Today | Show tasks due on the selected local day and distinguish overdue work |
| Calendar | Navigate months and open tasks by due date |
| Categories | Manage category names and handle categories still in use |
| Tags | Manage reusable labels and show linked tasks |
| Archive | Find archived tasks and restore them |
| Statistics | Show grouped totals as accessible tables and Chart.js charts. Export matching data as CSV |

Deletion, status updates and CSV downloads are actions. They do not count as extra pages.

## Acceptance criteria

- PHP reads GET parameters for search, category, priority, status, difficulty, tag, dates, sorting and page. Preserve filters across navigation and use a stable tie breaker for equal sort values.
- Use POST with session CSRF protection for changes. Reject missing tasks, unknown lookup IDs, invalid dates and blank titles. Show clear validation errors. Reloading after success must not repeat a write.
- Save a status transition and its history entry atomically. Submitting the same status twice must not create a second transition.
- PHP or SQL computes statistics. Charts, tables and exports must agree for the same filters. Include tasks with no tags and count each task once in overall totals.
- Use responsive semantic HTML, visible focus, readable labels and empty states. Follow the visual and technical constraints in [AGENTS.md](../AGENTS.md).

## Decisions before schema implementation

Recommended starting points, subject to approval in Milestone 1.

- Retire assignment tables for single-user use. Allow one optional category and multiple tags per task.
- Keep the SQL classification labels and three priority levels. Decide whether any legacy data needs migration.
- Allow optional descriptions and due dates. Distinguish creation, deadline and actual completion. Confirm whether a planned start is needed and select a timezone for Today.
- Keep archive reversible and independent of status. Exclude archived tasks from normal views. Decide whether confirmed deletion permanently removes history and subtasks or retains recoverable records.
- Confirm how to restrict access on Alwaysdata. Anyone able to reach an unrestricted deployment could change data without signing in.
