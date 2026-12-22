-- Run once after schema.sql in an empty installation.
-- Asia/Baku currently uses UTC+04:00. This affects only the import connection.
SET SESSION time_zone = '+04:00';
START TRANSACTION;
SET @day = CURDATE();

INSERT INTO CATEGORY VALUES
    (1, 'General', '#D67722'),
    (2, 'Studies', '#286EAD'),
    (3, 'Work', '#387E56'),
    (4, 'Personal', NULL),
    (5, 'Shopping', NULL),
    (6, 'Home', NULL);

INSERT INTO PRIORITY VALUES
    (1, 'Low'),
    (2, 'Medium'),
    (3, 'High');

INSERT INTO STATUS VALUES
    (1, 'Pending'),
    (2, 'In Progress'),
    (3, 'Completed'),
    (4, 'Cancelled');

INSERT INTO DIFFICULTY VALUES
    (1, 'Easy'),
    (2, 'Medium'),
    (3, 'Hard');

INSERT INTO TAG VALUES
    (1, 'Repair', '#D67722'),
    (2, 'Planning', '#286EAD'),
    (3, 'Urgent', '#387E56'),
    (4, 'Routine', NULL),
    (5, 'Documentation', NULL),
    (6, 'Campus', NULL),
    (7, 'Reading', NULL),
    (8, 'Finance', NULL),
    (9, 'Errands', NULL),
    (10, 'Backend', NULL);

-- Each task starts Pending. Completed tasks pass through In Progress.
INSERT INTO TASK
    (task_id, task_title, category_id, priority_id, difficulty_id, status_id,
     task_begin_date, due_date, created_at, updated_at, completed_at, archived_at)
VALUES
    (1, 'Prepare database defense slides', 2, 3, 1, 2,
     @day - INTERVAL 9 DAY, @day + INTERVAL (0) DAY,
     @day - INTERVAL 10 DAY, @day - INTERVAL 8 DAY, NULL, NULL),
    (2, 'Review calculus exercises', 2, 2, 1, 1,
     @day - INTERVAL 10 DAY, @day + INTERVAL (-2) DAY,
     @day - INTERVAL 11 DAY, @day - INTERVAL 11 DAY, NULL, NULL),
    (3, 'Submit lab report', 2, 1, 1, 3,
     @day - INTERVAL 93 DAY, @day - INTERVAL 88 DAY,
     @day - INTERVAL 94 DAY, @day - INTERVAL 89 DAY, @day - INTERVAL 89 DAY, NULL),
    (4, 'Book study room', 2, 3, 2, 4,
     @day - INTERVAL 12 DAY, @day - INTERVAL 7 DAY,
     @day - INTERVAL 13 DAY, @day - INTERVAL 10 DAY, NULL, NULL),
    (5, 'Test PHP forms', 2, 2, 2, 2,
     @day - INTERVAL 13 DAY, NULL,
     @day - INTERVAL 14 DAY, @day - INTERVAL 12 DAY, NULL, NULL),
    (6, 'Organize inventory list', 3, 1, 2, 1,
     @day - INTERVAL 14 DAY, @day + INTERVAL (12) DAY,
     @day - INTERVAL 15 DAY, @day - INTERVAL 15 DAY, NULL, NULL),
    (7, 'Create maintenance report', 3, 3, 3, 3,
     @day - INTERVAL 81 DAY, @day - INTERVAL 76 DAY,
     @day - INTERVAL 82 DAY, @day - INTERVAL 77 DAY, @day - INTERVAL 77 DAY, NULL),
    (8, 'Prepare race strategy', 4, 2, 3, 4,
     @day - INTERVAL 16 DAY, @day - INTERVAL 11 DAY,
     @day - INTERVAL 17 DAY, @day - INTERVAL 14 DAY, NULL, NULL),
    (9, 'Repair sewer pipe', 6, 1, 3, 2,
     @day - INTERVAL 17 DAY, @day + INTERVAL (0) DAY,
     @day - INTERVAL 18 DAY, @day - INTERVAL 16 DAY, NULL, NULL),
    (10, 'Renew library card', 4, 3, 1, 1,
     @day - INTERVAL 18 DAY, @day + INTERVAL (-2) DAY,
     @day - INTERVAL 19 DAY, @day - INTERVAL 19 DAY, NULL, NULL),
    (11, 'Collect grocery order', 5, 2, 1, 3,
     @day - INTERVAL 69 DAY, @day - INTERVAL 64 DAY,
     @day - INTERVAL 70 DAY, @day - INTERVAL 65 DAY, @day - INTERVAL 65 DAY, NULL),
    (12, 'Buy printer paper', 5, 1, 1, 4,
     @day - INTERVAL 20 DAY, @day - INTERVAL 15 DAY,
     @day - INTERVAL 21 DAY, @day - INTERVAL 18 DAY, NULL, NULL),
    (13, 'Plan weekend hike', 4, 3, 2, 2,
     @day - INTERVAL 21 DAY, NULL,
     @day - INTERVAL 22 DAY, @day - INTERVAL 20 DAY, NULL, NULL),
    (14, 'Schedule dentist appointment', 4, 2, 2, 1,
     @day - INTERVAL 22 DAY, @day + INTERVAL (12) DAY,
     @day - INTERVAL 23 DAY, @day - INTERVAL 23 DAY, NULL, NULL),
    (15, 'Clean kitchen', 6, 1, 2, 3,
     @day - INTERVAL 57 DAY, @day - INTERVAL 52 DAY,
     @day - INTERVAL 58 DAY, @day - INTERVAL 53 DAY, @day - INTERVAL 53 DAY, NULL),
    (16, 'Replace desk lamp', 6, 3, 3, 4,
     @day - INTERVAL 24 DAY, @day - INTERVAL 19 DAY,
     @day - INTERVAL 25 DAY, @day - INTERVAL 22 DAY, NULL, NULL),
    (17, 'Back up lecture notes', 2, 2, 3, 2,
     @day - INTERVAL 25 DAY, @day + INTERVAL (0) DAY,
     @day - INTERVAL 26 DAY, @day - INTERVAL 24 DAY, NULL, NULL),
    (18, 'Write SQL queries', 2, 1, 3, 1,
     @day - INTERVAL 26 DAY, @day + INTERVAL (-2) DAY,
     @day - INTERVAL 27 DAY, @day - INTERVAL 27 DAY, NULL, NULL),
    (19, 'Check project requirements', 2, 3, 1, 3,
     @day - INTERVAL 45 DAY, @day - INTERVAL 40 DAY,
     @day - INTERVAL 46 DAY, @day - INTERVAL 41 DAY, @day - INTERVAL 41 DAY, NULL),
    (20, 'Revise network protocols', 2, 2, 1, 4,
     @day - INTERVAL 28 DAY, @day - INTERVAL 23 DAY,
     @day - INTERVAL 29 DAY, @day - INTERVAL 26 DAY, NULL, NULL),
    (21, 'Print exam timetable', 2, 1, 1, 2,
     @day - INTERVAL 29 DAY, NULL,
     @day - INTERVAL 30 DAY, @day - INTERVAL 28 DAY, NULL, NULL),
    (22, 'Update work schedule', 3, 3, 2, 1,
     @day - INTERVAL 30 DAY, @day + INTERVAL (12) DAY,
     @day - INTERVAL 31 DAY, @day - INTERVAL 31 DAY, NULL, NULL),
    (23, 'Review monthly budget', 4, 2, 2, 3,
     @day - INTERVAL 33 DAY, @day - INTERVAL 28 DAY,
     @day - INTERVAL 34 DAY, @day - INTERVAL 29 DAY, @day - INTERVAL 29 DAY, NULL),
    (24, 'Order replacement charger', 5, 1, 2, 4,
     @day - INTERVAL 32 DAY, @day - INTERVAL 27 DAY,
     @day - INTERVAL 33 DAY, @day - INTERVAL 30 DAY, NULL, NULL),
    (25, 'Sort recycling', 6, 3, 3, 2,
     @day - INTERVAL 33 DAY, @day + INTERVAL (0) DAY,
     @day - INTERVAL 34 DAY, @day - INTERVAL 32 DAY, NULL, NULL),
    (26, 'Plan summer internship', 4, 2, 3, 1,
     @day - INTERVAL 34 DAY, @day + INTERVAL (-2) DAY,
     @day - INTERVAL 35 DAY, @day - INTERVAL 35 DAY, NULL, NULL),
    (27, 'Email project supervisor', 2, 1, 3, 3,
     @day - INTERVAL 21 DAY, @day - INTERVAL 16 DAY,
     @day - INTERVAL 22 DAY, @day - INTERVAL 17 DAY, @day - INTERVAL 17 DAY, NULL),
    (28, 'Read research paper', 2, 3, 1, 4,
     @day - INTERVAL 36 DAY, @day - INTERVAL 31 DAY,
     @day - INTERVAL 37 DAY, @day, NULL, @day),
    (29, 'Reconcile receipts', 4, 2, 1, 2,
     @day - INTERVAL 37 DAY, NULL,
     @day - INTERVAL 38 DAY, @day, NULL, @day),
    (30, 'Return borrowed books', 2, 1, 1, 1,
     @day - INTERVAL 38 DAY, @day + INTERVAL (12) DAY,
     @day - INTERVAL 39 DAY, @day, NULL, @day);

UPDATE TASK SET task_desc = 'Explain keys, joins and transactions.', updated_at = updated_at
WHERE task_id = 1;

INSERT INTO TASK_TAG VALUES
    (1,5),(1,6),(1,10),(2,6),(3,5),(3,6),(4,6),(5,10),(5,3),
    (6,4),(7,5),(8,2),(9,1),(9,3),(10,9),(11,9),(13,2),(14,9),
    (15,4),(16,1),(17,6),(18,10),(19,5),(20,7),(23,8),(28,7),(29,8);

INSERT INTO SUBTASK (task_id, title, is_completed, created_at, completed_at) VALUES
    (1,'Draw ER diagram',1,@day - INTERVAL 7 DAY,@day - INTERVAL 5 DAY),
    (1,'Practice presentation',0,@day - INTERVAL 7 DAY,NULL),
    (5,'Check required fields',0,@day - INTERVAL 2 DAY,NULL),
    (3,'Attach measurements',1,@day - INTERVAL 91 DAY,@day - INTERVAL 90 DAY);

INSERT INTO TASK_STATUS_HISTORY (task_id, previous_status_id, new_status_id, changed_at)
SELECT task_id, NULL, 1, created_at FROM TASK
UNION ALL
SELECT task_id, 1, 2, created_at + INTERVAL 2 DAY FROM TASK WHERE status_id IN (2,3)
UNION ALL
SELECT task_id, 2, 3, completed_at FROM TASK WHERE status_id = 3
UNION ALL
SELECT task_id, 1, 4, created_at + INTERVAL 3 DAY FROM TASK WHERE status_id = 4;

COMMIT;
