-- 1. All tasks, including archived rows
SELECT t.*, c.category_name, p.priority_name, s.status_name, d.difficulty_name
FROM TASK t
JOIN CATEGORY c USING (category_id)
JOIN PRIORITY p USING (priority_id)
JOIN STATUS s USING (status_id)
JOIN DIFFICULTY d USING (difficulty_id);

-- 2. One row per task, including untagged tasks
SELECT t.task_id, t.task_title, GROUP_CONCAT(g.tag_name ORDER BY g.tag_name) AS tags
FROM TASK t LEFT JOIN TASK_TAG x USING (task_id)
LEFT JOIN TAG g USING (tag_id)
GROUP BY t.task_id, t.task_title;

-- 3. Unarchived counts by status, including empty groups
SELECT l.status_name, COUNT(t.task_id) AS total
FROM STATUS l LEFT JOIN TASK t ON t.status_id = l.status_id AND t.archived_at IS NULL
GROUP BY l.status_id, l.status_name;

-- 4. Unarchived counts by priority, including empty groups
SELECT l.priority_name, COUNT(t.task_id) AS total
FROM PRIORITY l LEFT JOIN TASK t ON t.priority_id = l.priority_id AND t.archived_at IS NULL
GROUP BY l.priority_id, l.priority_name;

-- 5. Unarchived counts by category, including empty groups
SELECT l.category_name, COUNT(t.task_id) AS total
FROM CATEGORY l LEFT JOIN TASK t ON t.category_id = l.category_id AND t.archived_at IS NULL
GROUP BY l.category_id, l.category_name;

-- 6. Overdue, open tasks only
SELECT task_id, task_title, due_date
FROM TASK JOIN STATUS USING (status_id)
WHERE archived_at IS NULL AND status_name IN ('Pending','In Progress')
  AND due_date < CURDATE()
ORDER BY due_date, task_id;

-- 7. Due today, open tasks only
SELECT task_id, task_title, due_date
FROM TASK JOIN STATUS USING (status_id)
WHERE archived_at IS NULL AND status_name IN ('Pending','In Progress')
  AND due_date = CURDATE()
ORDER BY due_date, task_id;

-- 8. Upcoming within fourteen days, open tasks only
SELECT task_id, task_title, due_date
FROM TASK JOIN STATUS USING (status_id)
WHERE archived_at IS NULL AND status_name IN ('Pending','In Progress')
  AND due_date BETWEEN CURDATE() + INTERVAL 1 DAY AND CURDATE() + INTERVAL 14 DAY
ORDER BY due_date, task_id;

-- 9. Completion percentage of all unarchived tasks
SELECT COALESCE(ROUND(100 * COUNT(completed_at) / NULLIF(COUNT(*),0),2),0) AS percent_done
FROM TASK WHERE archived_at IS NULL;

-- 10. Historical completions by month, including archived tasks
SELECT DATE_FORMAT(completed_at,'%Y-%m') AS month_key, COUNT(*) AS total
FROM TASK WHERE completed_at IS NOT NULL
GROUP BY DATE_FORMAT(completed_at,'%Y-%m') ORDER BY month_key;

-- 11. Elapsed hours since creation, NULL if no observations
SELECT AVG(TIMESTAMPDIFF(SECOND,created_at,completed_at))/3600 AS average_hours
FROM TASK WHERE completed_at IS NOT NULL;

-- 12. Tag popularity across all tasks
SELECT g.tag_name, COUNT(x.task_id) AS uses_count
FROM TAG g LEFT JOIN TASK_TAG x USING (tag_id)
GROUP BY g.tag_id, g.tag_name ORDER BY uses_count DESC, g.tag_name;

-- 13. Subtask progress, zero when no subtasks
SELECT t.task_id, COALESCE(ROUND(100 * AVG(b.is_completed),2),0) AS percent_done
FROM TASK t LEFT JOIN SUBTASK b USING (task_id) GROUP BY t.task_id;

-- 14. Timeline with both roles of STATUS
SELECT h.task_id, h.changed_at, a.status_name AS previous_status, b.status_name AS new_status
FROM TASK_STATUS_HISTORY h
LEFT JOIN STATUS a ON a.status_id = h.previous_status_id
JOIN STATUS b ON b.status_id = h.new_status_id
ORDER BY h.task_id, h.changed_at, h.history_id;

-- 15. Search title or description
SELECT task_id, task_title FROM TASK
WHERE archived_at IS NULL AND (task_title LIKE '%SQL%' OR task_desc LIKE '%SQL%');

-- 16. High priority Studies tasks in progress
SELECT task_id, task_title FROM TASK
JOIN CATEGORY USING (category_id)
JOIN PRIORITY USING (priority_id)
JOIN STATUS USING (status_id)
WHERE archived_at IS NULL AND category_name = 'Studies'
  AND priority_name = 'High' AND status_name = 'In Progress';

-- 17. Second page, undated last
SELECT task_id, task_title, due_date FROM TASK WHERE archived_at IS NULL
ORDER BY due_date IS NULL, due_date, task_id LIMIT 10 OFFSET 10;

-- 18. Archive
SELECT task_id, task_title, archived_at FROM TASK WHERE archived_at IS NOT NULL
ORDER BY archived_at DESC, task_id;

-- 19. Tasks with several tags
SELECT task_id, COUNT(*) AS tag_count FROM TASK_TAG
GROUP BY task_id HAVING COUNT(*) >= 2;

-- 20. Unassigned to any tag
SELECT t.task_id, t.task_title FROM TASK t
WHERE NOT EXISTS (SELECT 1 FROM TASK_TAG x WHERE x.task_id = t.task_id);
