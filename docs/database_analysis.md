# Coursework analysis

## Browser workflow

Frontend/index.html builds selects from inline arrays and accepts difficulty through radio buttons. JavaScript intercepts submission, appends an object to the JSON array under localStorage key `tasks`, alerts and resets the form. Most controls lack names for native form submission. Associate labels explicitly and add names when building the PHP form.

Frontend/tasks.html duplicates the lookup arrays, reads that key and builds two tables. Status buttons disable the current choice and rewrite the array on change. IDs 3 and 4 both appear under Completed. A deleted task can be reopened. There is no actual removal or history. Difficulty is saved but omitted from the list. Raw title and description interpolation into HTML risks markup injection. Escape output in PHP.

Frontend/style.css uses #111417, orange #ff8c00, a 40px grid, monospace headings, striped tables and a 600px form. At 640px and below, table cells use data-label captions. Both pages lack a viewport declaration, and the radio wrapper lacks the .radio-group class targeted by flex rules. Preserve the visual cues and test the new markup on narrow screens.

## Relational model

Database/task_management_database.sql defines eight tables and seeds six tasks. Each lookup has a unique name. TASK has an auto-increment primary key and three required foreign keys.

| Parent | Relationship | Evidence |
| --- | --- | --- |
| STATUS | One to many TASK | Each task has one status |
| PRIORITY | One to many TASK | Each task has one priority |
| DIFFICULTY | One to many TASK | Each task has one difficulty |
| TASK and TAG | Many to many via TASK_TAG | Ten links across five tags |
| TASK and USER | Many to many via TASK_USER | Seven links across three users. Task 6 has two users |

Both junctions use the pair of foreign keys as the primary key. Duplicate pairs are prevented. Neither junction requires every task to have a link. No delete cascades are declared, so referenced tasks cannot simply be removed with foreign keys enforced.

## Query review

Database/task_management_queries.txt contains five examples despite its opening note about two. It mixes prose with SQL.

1. Joining TASK_USER filters for user 1. This is unnecessary if assignments are retired.
2. STATUS left joins TASK and counts task IDs, retaining empty groups. The seeds give 2 To Do, 3 In Progress and 1 Completed. Keep archive restrictions in the join to preserve zero counts.
3. Overdue means planned finish before CURDATE() and status other than Completed. Today and NULL dates are excluded. Align database and PHP calendar dates.
4. Three inner joins supply classification names without multiplying tasks.
5. Inner joins return one row per tag link and omit untagged tasks. For pagination, select task IDs first or filter with EXISTS. Count distinct tasks when joins multiply rows.

Database/mongoDBcollections.js mirrors the six tasks and three classification collections with date strings. Database/mongoDBAggregation.js uses lookup, unwind and projection to nest classification details, similar to query 4. Neither includes users or tags. These exercises have no runtime role.

## Integration differences

| Browser | SQL | Consequence |
| --- | --- | --- |
| idTask from Date.now() | task_id INT AUTO_INCREMENT | Milliseconds exceed signed INT. Generate new IDs in SQL |
| taskName and optional taskDescription without length limits | task_title VARCHAR(100) and task_desc VARCHAR(255), both NOT NULL | Validate lengths and decide whether blank descriptions are allowed. Empty strings differ from NULL |
| taskCreatedDate from UTC | Required task_begin_date | Creation and planned start may differ, especially near midnight |
| Required taskDesiredCompletionDate | Nullable task_finish_date | Query 3 treats finish as due. Actual completion needs separate tracking |
| Waiting, In Progress, Completed, Deleted | To Do, In Progress, Completed | ID 4 is invalid. Separate deletion and archiving from progress |
| Not Important, Somewhat Important, Important, Very Important | Low, Medium, High | Four levels cannot map directly to three |
| Easy, Normal, Hard | Easy, Medium, Hard | Middle label differs |
| One idResponsible for Self, Team or Unassigned | Named people through TASK_USER | Matching numbers identify unrelated concepts |
| No tags | TASK_TAG | Support zero or more tags per task |

Neither submission models categories, subtasks, status history or an independent archive. No migration of browser data is assumed. If required, agree on mappings before importing anything.
