# Task Manager database

## Import

Use an empty selected database with strict SQL mode, foreign keys and CHECK enforcement enabled. Target MySQL 8.0.16+ or MariaDB 10.2.1+ with window functions. In phpMyAdmin select the database, then use Import separately for [schema.sql](../sql/schema.sql) and [seed.sql](../sql/seed.sql), in order, once only. The seed includes essential lookup values and demonstration rows. Do not rerun over existing data. DDL can commit implicitly.

Run [queries.sql](../sql/queries.sql) for reports. Run [tests.sql](../sql/tests.sql) only on a fresh development seed in a separate session. Each ordinary result should be 1. Copy each commented negative case separately and roll back in the same session after the expected error. Never run these tests against live data.

## Relationships

```mermaid
erDiagram
    CATEGORY ||--o{ TASK : groups
    PRIORITY ||--o{ TASK : ranks
    STATUS ||--o{ TASK : describes
    DIFFICULTY ||--o{ TASK : rates
    TASK ||--o{ TASK_TAG : has
    TAG ||--o{ TASK_TAG : labels
    TASK ||--o{ SUBTASK : contains
    TASK ||--o{ TASK_STATUS_HISTORY : records
    STATUS o|--o{ TASK_STATUS_HISTORY : previous
    STATUS ||--o{ TASK_STATUS_HISTORY : next
```

Each task has exactly one of each classification. RESTRICT protects referenced classifications, including both history roles. A task may have any number of tags and vice versa. Deleting either endpoint cascades to its links only. Task deletion also cascades to subtasks and history. Archiving retains all relationships.

## Data dictionary

IDs are INT. Each single-column primary key auto-increments. All fields are required unless marked ?. Event times use DATETIME in the agreed application clock.

| Table | Columns and meaning |
| --- | --- |
| CATEGORY | category_id PK, category_name unique VARCHAR(50), color? VARCHAR(7) |
| TAG | tag_id PK, tag_name unique VARCHAR(50), color? VARCHAR(7) |
| STATUS | status_id PK, status_name unique VARCHAR(50). Fixed keys 1 Pending, 2 In Progress, 3 Completed, 4 Cancelled |
| PRIORITY | priority_id PK, priority_name unique VARCHAR(50). Low, Medium, High |
| DIFFICULTY | difficulty_id PK, difficulty_name unique VARCHAR(50). Easy, Medium, Hard |
| TASK | task_id PK, task_title VARCHAR(100), task_desc? TEXT, task_begin_date DATE (planned), due_date? DATE, created_at, updated_at, completed_at?, archived_at?, category_id, priority_id, status_id and difficulty_id FKs |
| TASK_TAG | task_id and tag_id FKs form the composite PK |
| SUBTASK | subtask_id PK, task_id FK, title VARCHAR(100), is_completed BOOLEAN default false, created_at, completed_at? |
| TASK_STATUS_HISTORY | history_id PK, task_id FK, previous_status_id? and new_status_id reference STATUS, changed_at |

## Design and enforcement

The coursework's user and assignment tables are retired. Categories, subtasks, status events and archive dates extend the original model. Pending replaces To Do. The former finish date is explicitly a deadline. The optional TEXT description accommodates longer notes.

Atomic values avoid comma-separated lists. The junction key prevents duplicate pairs. Names and optional #RRGGBB colors belong to their lookup rows so renaming a tag requires one update. Each subtask and transition has its own row. Current status is retained for efficient reads, so writes must keep it consistent with history.

InnoDB supplies supporting FK indexes where missing. The junction PK supports task-first reads and the tag FK supports reverse lookup. The timeline index orders events per task with history_id breaking ties. The archive and deadline index supports equality on archived_at followed by a date range. Unique names already have indexes. Check plans before adding more.

SQL checks nonblank titles and names, color format, date order, completion times and subtask flag consistency. Keep status key 3 fixed. Only Completed may have completed_at and it must have one. The database rejects identical old and new statuses. It cannot ensure a complete chain across rows with these checks alone.

PHP must validate calendar dates, lengths, whitespace, colors and IDs, preserve fixed classifications and use matching PHP and SQL timezones. Creation must insert the task and its initial NULL-to-current event together. For transitions begin a transaction, lock the task with SELECT FOR UPDATE, skip unchanged status, update status and completed_at together, insert the event with the same time, then commit. Roll back both writes on any failure. Clear completed_at on reopening or cancellation. Archive independently. updated_at tracks task row edits automatically. Touch it explicitly if child changes should count.

## Defense examples and verification

- Q1–2 show classification joins and tag aggregation. Q3–5 count non-null task keys after a left join so General appears with zero. Never sum task counts from expanded tag rows.
- Q6–8 select unarchived Pending or In Progress tasks before today, today or over the next 14 days. Missing deadlines match none.
- Q9 divides completed by all unarchived tasks including cancelled ones, returning zero for an empty denominator. Q10–11 use current completion timestamps including archived rows, counting each task once. Reopened work leaves those reports. Missing months produce no rows and an undefined mean is NULL.
- Q12–14 demonstrate tag frequency, averaging boolean flags and joining STATUS twice. Q15–18 show search, combined conditions, deterministic pages and archive retrieval. Q19 filters groups with HAVING. Q20 uses NOT EXISTS to find untagged tasks.

On MariaDB 10.11.20 all 20 examples ran. The fresh seed produced 30 tasks, 27 tag links, 4 subtasks and 59 events. Eight tasks lack tags. Four have several tags. Seven of 27 unarchived tasks were complete (25.93%). Task 1 showed 50% subtask progress. All ten checks returned 1 including detection of a deliberately missing event. Seven isolated invalid writes were rejected. Relative dates move with the import day.
