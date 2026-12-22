<?php
final class TaskRepository
{
    public function __construct(private PDO $db) {}

    public function categories(): array
    {
        $categories = [];
        foreach ($this->db->query('SELECT * FROM CATEGORY ORDER BY category_name') as $row) {
            $categories[$row['category_id']] = new Category($row['category_id'], $row['category_name'], $row['color']);
        }
        return $categories;
    }

    public function statuses(): array
    {
        $statuses = [];
        foreach ($this->db->query('SELECT * FROM STATUS ORDER BY status_id') as $row) {
            $statuses[$row['status_id']] = new Status($row['status_id'], $row['status_name']);
        }
        return $statuses;
    }

    public function listTasks(?int $category, ?int $status): array
    {
        $where = 't.archived_at IS NULL';
        $values = [];
        if ($category !== null) {
            $where .= ' AND t.category_id = :category';
            $values['category'] = $category;
        }
        if ($status !== null) {
            $where .= ' AND t.status_id = :status';
            $values['status'] = $status;
        }
        return $this->load($where, $values);
    }

    public function find(int $id): ?Task
    {
        return $this->load('t.task_id = :id', ['id' => $id])[$id] ?? null;
    }

    private function load(string $where, array $values): array
    {
        // Aggregate children before joining so each task appears once.
        $statement = $this->db->prepare("
            SELECT t.*, c.category_name, c.color, p.priority_name, s.status_name, d.difficulty_name,
                   b.total, b.done
            FROM TASK t
            JOIN CATEGORY c USING (category_id)
            JOIN PRIORITY p USING (priority_id)
            JOIN STATUS s USING (status_id)
            JOIN DIFFICULTY d USING (difficulty_id)
            LEFT JOIN (
                SELECT task_id, COUNT(*) AS total, SUM(is_completed) AS done
                FROM SUBTASK GROUP BY task_id
            ) b USING (task_id)
            WHERE $where ORDER BY t.task_id");
        foreach ($values as $key => $value) {
            $statement->bindValue(':' . $key, $value, PDO::PARAM_INT);
        }
        $statement->execute();
        $tasks = [];
        while ($r = $statement->fetch()) {
            $tasks[$r['task_id']] = new Task(
                $r['task_id'], $r['task_title'], $r['task_desc'],
                new Category($r['category_id'], $r['category_name'], $r['color']),
                new Priority($r['priority_id'], $r['priority_name']),
                new Status($r['status_id'], $r['status_name']),
                new Difficulty($r['difficulty_id'], $r['difficulty_name']),
                $r['task_begin_date'], $r['due_date'], $r['created_at'], $r['updated_at'],
                $r['completed_at'], $r['archived_at'], $r['total'] ?? 0, $r['done'] ?? 0
            );
        }

        // Load all matching tags in one additional query.
        if ($tasks) {
            $marks = implode(',', array_fill(0, count($tasks), '?'));
            $tags = $this->db->prepare("SELECT x.task_id, g.* FROM TASK_TAG x
                JOIN TAG g USING (tag_id) WHERE x.task_id IN ($marks) ORDER BY g.tag_name");
            $tags->execute(array_keys($tasks));
            foreach ($tags as $row) {
                $tasks[$row['task_id']]->addTag(new Tag($row['tag_id'], $row['tag_name'], $row['color']));
            }
        }
        return $tasks;
    }

    public function subtasks(int $id): array
    {
        $query = $this->db->prepare('SELECT title, is_completed FROM SUBTASK WHERE task_id = ? ORDER BY subtask_id');
        $query->execute([$id]);
        return $query->fetchAll();
    }

    public function history(int $id): array
    {
        $query = $this->db->prepare('SELECT h.changed_at, a.status_name AS previous_name, b.status_name AS new_name
            FROM TASK_STATUS_HISTORY h
            LEFT JOIN STATUS a ON a.status_id = h.previous_status_id
            JOIN STATUS b ON b.status_id = h.new_status_id
            WHERE h.task_id = ? ORDER BY h.changed_at, h.history_id');
        $query->execute([$id]);
        return $query->fetchAll();
    }
}
