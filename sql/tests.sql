-- Fresh seed only. Every result below must be 1.
START TRANSACTION;
SELECT COUNT(*) = 30 AND COUNT(DISTINCT task_id) = 30 AS tasks_ok FROM TASK;
SELECT COUNT(*) = 35 AND COUNT(DISTINCT task_id) = 30 AND COUNT(tag_id) = 27 AS joins_ok
FROM TASK LEFT JOIN TASK_TAG USING (task_id);
SELECT COUNT(*) = 27 AND COUNT(completed_at) = 7 AS totals_ok FROM TASK WHERE archived_at IS NULL;

INSERT INTO TASK_TAG VALUES (1,1);
SELECT COUNT(*) = 4 AS valid_link FROM TASK_TAG WHERE task_id = 1;
UPDATE TASK SET due_date = task_begin_date WHERE task_id = 1;
SELECT due_date = task_begin_date AS boundary_ok FROM TASK WHERE task_id = 1;

DELETE FROM TAG WHERE tag_id = 1;
SELECT NOT EXISTS (SELECT 1 FROM TASK_TAG WHERE tag_id = 1)
   AND (SELECT COUNT(*) FROM TASK) = 30 AS tag_cascade;
DELETE FROM TASK WHERE task_id = 1;
SELECT NOT EXISTS (SELECT 1 FROM TASK_TAG WHERE task_id = 1)
   AND NOT EXISTS (SELECT 1 FROM SUBTASK WHERE task_id = 1)
   AND NOT EXISTS (SELECT 1 FROM TASK_STATUS_HISTORY WHERE task_id = 1)
   AND EXISTS (SELECT 1 FROM TAG WHERE tag_id = 5) AS task_cascade;
ROLLBACK;

-- Audit initial events, adjacent transitions and latest task state.
START TRANSACTION;
WITH timeline AS (
    SELECT h.*, LAG(new_status_id) OVER (
        PARTITION BY task_id ORDER BY changed_at, history_id
    ) AS prior_id,
    ROW_NUMBER() OVER (
        PARTITION BY task_id ORDER BY changed_at DESC, history_id DESC
    ) AS newest
    FROM TASK_STATUS_HISTORY h
)
SELECT COUNT(*) = 0 AS history_ok
FROM TASK t LEFT JOIN timeline h USING (task_id)
WHERE h.history_id IS NULL OR NOT (h.previous_status_id <=> h.prior_id)
   OR (h.newest = 1 AND h.new_status_id <> t.status_id)
   OR (h.prior_id IS NULL AND h.changed_at <> t.created_at);
-- Simulate a missing history write. Audit should detect one mismatch.
UPDATE TASK SET status_id = 1 WHERE task_id = 1;
WITH timeline AS (
    SELECT h.*, LAG(new_status_id) OVER (
        PARTITION BY task_id ORDER BY changed_at, history_id
    ) AS prior_id,
    ROW_NUMBER() OVER (
        PARTITION BY task_id ORDER BY changed_at DESC, history_id DESC
    ) AS newest
    FROM TASK_STATUS_HISTORY h
)
SELECT COUNT(*) = 1 AS mismatch_detected
FROM TASK t LEFT JOIN timeline h USING (task_id)
WHERE h.history_id IS NULL OR NOT (h.previous_status_id <=> h.prior_id)
   OR (h.newest = 1 AND h.new_status_id <> t.status_id)
   OR (h.prior_id IS NULL AND h.changed_at <> t.created_at);
ROLLBACK;
SELECT COUNT(*) = 59 AS restored FROM TASK_STATUS_HISTORY;

-- NEGATIVE CASES. Run each line separately in a dedicated session.
-- Each middle statement must fail. Issue ROLLBACK if the client stops on error.
/*
START TRANSACTION; INSERT INTO TASK_TAG VALUES (1,-1); ROLLBACK;
START TRANSACTION; INSERT INTO TASK_TAG VALUES (1,5); ROLLBACK;
START TRANSACTION; UPDATE TASK SET due_date = task_begin_date - INTERVAL 1 DAY WHERE task_id = 1; ROLLBACK;
START TRANSACTION; DELETE FROM CATEGORY WHERE category_id = 2; ROLLBACK;
START TRANSACTION; UPDATE TASK SET status_id = 3 WHERE task_id = 1; ROLLBACK;
START TRANSACTION; UPDATE TASK_STATUS_HISTORY SET previous_status_id = new_status_id WHERE task_id = 1; ROLLBACK;
START TRANSACTION; UPDATE TASK SET status_id = 1 WHERE task_id = 3; ROLLBACK;
*/
