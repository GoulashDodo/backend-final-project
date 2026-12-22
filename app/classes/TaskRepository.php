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

    private function taskConditions(array $filters): array
    {
        $where = 't.archived_at IS NULL';
        $values = [];
        foreach (['category', 'priority', 'difficulty', 'status'] as $name) {
            if (isset($filters[$name])) {
                $where .= " AND t.{$name}_id = :$name";
                $values[$name] = $filters[$name];
            }
        }
        if (isset($filters['tag'])) {
            $where .= ' AND EXISTS (SELECT 1 FROM TASK_TAG x WHERE x.task_id = t.task_id AND x.tag_id = :tag)';
            $values['tag'] = $filters['tag'];
        }
        foreach (['from' => '>=', 'to' => '<='] as $name => $operator) {
            if (isset($filters[$name])) {
                $where .= " AND t.due_date $operator :$name";
                $values[$name] = $filters[$name];
            }
        }
        if (isset($filters['q'])) {
            // Match literal %, _ and !. Native prepares require distinct placeholders.
            $pattern = '%' . strtr($filters['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $where .= " AND (t.task_title LIKE :title ESCAPE '!' OR t.task_desc LIKE :description ESCAPE '!')";
            $values['title'] = $values['description'] = $pattern;
        }

        return [$where, $values];
    }

    public function boardTasks(array $filters): array
    {
        [$where, $values] = $this->taskConditions($filters);
        return $this->load($where, $values, 't.due_date IS NULL, t.due_date, t.task_id', false);
    }

    public function listTasks(array $filters): array
    {
        [$where, $values] = $this->taskConditions($filters);
        $count = $this->db->prepare("SELECT COUNT(*) FROM TASK t WHERE $where");
        $count->execute($values);
        $total = (int) $count->fetchColumn();
        $size = $filters['size'] ?? 10;
        $pages = max(1, (int) ceil($total / $size));
        // A status change can remove the final row of a filtered page.
        $current = min($filters['page'] ?? 1, $pages);

        $columns = [
            'title' => 't.task_title', 'created' => 't.created_at', 'due' => 't.due_date',
            'priority' => 't.priority_id', 'difficulty' => 't.difficulty_id', 'status' => 't.status_id',
        ];
        $column = $columns[$filters['sort'] ?? 'created'];
        $direction = ($filters['direction'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        $nullsLast = $column === 't.due_date' ? 't.due_date IS NULL, ' : '';
        $order = "$nullsLast$column $direction, t.task_id $direction LIMIT :size OFFSET :offset";
        $values['size'] = $size;
        $values['offset'] = ($current - 1) * $size;
        $tasks = $this->load($where, $values, $order);
        return compact('tasks', 'total', 'pages', 'current');
    }

    public function find(int $id): ?Task
    {
        return $this->load('t.task_id = :id', ['id' => $id])[$id] ?? null;
    }

    private function load(string $where, array $values, string $order = 't.task_id', bool $withTags = true): array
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
            WHERE $where ORDER BY $order");
        foreach ($values as $key => $value) {
            $statement->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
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
        if ($withTags && $tasks) {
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
        $query = $this->db->prepare('SELECT subtask_id, title, is_completed FROM SUBTASK WHERE task_id = ? ORDER BY subtask_id');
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

    public function archived(): array
    {
        return $this->load('t.archived_at IS NOT NULL', []);
    }

    public function choices(): array
    {
        return [
            'category' => $this->db->query('SELECT category_id, category_name FROM CATEGORY ORDER BY category_name')->fetchAll(PDO::FETCH_KEY_PAIR),
            'priority' => $this->db->query('SELECT priority_id, priority_name FROM PRIORITY ORDER BY priority_id')->fetchAll(PDO::FETCH_KEY_PAIR),
            'status' => $this->db->query('SELECT status_id, status_name FROM STATUS ORDER BY status_id')->fetchAll(PDO::FETCH_KEY_PAIR),
            'difficulty' => $this->db->query('SELECT difficulty_id, difficulty_name FROM DIFFICULTY ORDER BY difficulty_id')->fetchAll(PDO::FETCH_KEY_PAIR),
            'tags' => $this->db->query('SELECT tag_id, tag_name FROM TAG ORDER BY tag_name')->fetchAll(PDO::FETCH_KEY_PAIR),
        ];
    }

    private function transaction(callable $operation): mixed
    {
        $this->db->beginTransaction();
        try {
            $result = $operation();
            $this->db->commit();
            return $result;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    private function lockStatus(int $id): int
    {
        $query = $this->db->prepare('SELECT status_id FROM TASK WHERE task_id = ? FOR UPDATE');
        $query->execute([$id]);
        $status = $query->fetchColumn();
        if ($status === false) {
            throw new OutOfBoundsException();
        }
        return (int) $status;
    }

    private function recordHistory(int $id, ?int $previous, int $next): void
    {
        $this->db->prepare('INSERT INTO TASK_STATUS_HISTORY (task_id, previous_status_id, new_status_id)
            VALUES (?, ?, ?)')->execute([$id, $previous, $next]);
    }

    private function syncTags(int $id, array $tags, array $old): void
    {
        $remove = $this->db->prepare('DELETE FROM TASK_TAG WHERE task_id = ? AND tag_id = ?');
        foreach (array_diff($old, $tags) as $tag) {
            $remove->execute([$id, $tag]);
        }

        $insert = $this->db->prepare('INSERT INTO TASK_TAG (task_id, tag_id) VALUES (:task, :tag)');
        $insert->bindValue(':task', $id, PDO::PARAM_INT);
        // bindParam reads the current loop value each time execute runs.
        $tagId = 0;
        $insert->bindParam(':tag', $tagId, PDO::PARAM_INT);
        foreach (array_diff($tags, $old) as $tagId) {
            $insert->execute();
        }
    }

    public function create(array $data): int
    {
        return $this->transaction(function () use ($data) {
            $insert = $this->db->prepare('INSERT INTO TASK
                (task_title, task_desc, category_id, priority_id, difficulty_id, task_begin_date,
                 due_date, status_id, completed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, IF(?, NOW(), NULL))');
            $insert->execute([
                $data['title'], $data['description'], $data['category'], $data['priority'],
                $data['difficulty'], $data['start'], $data['due'], $data['status'],
                (int) ($data['status'] === Status::COMPLETED),
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->syncTags($id, $data['tags'], []);
            $this->recordHistory($id, null, $data['status']);
            return $id;
        });
    }

    // Both callers hold the parent row lock until history and task agree.
    private function transition(int $id, int $previous, int $next): void
    {
        if ($previous === $next) {
            return;
        }
        $this->db->prepare('UPDATE TASK SET status_id = ?, completed_at = IF(?, NOW(), NULL)
            WHERE task_id = ?')->execute([$next, (int) ($next === Status::COMPLETED), $id]);
        $this->recordHistory($id, $previous, $next);
    }

    public function updateStatus(int $id, int $status): void
    {
        $this->transaction(function () use ($id, $status) {
            $this->transition($id, $this->lockStatus($id), $status);
        });
    }

    public function update(int $id, array $data): void
    {
        $this->transaction(function () use ($id, $data) {
            $previous = $this->lockStatus($id);
            $this->db->prepare('UPDATE TASK SET task_title = ?, task_desc = ?, category_id = ?,
                priority_id = ?, difficulty_id = ?, task_begin_date = ?, due_date = ?, updated_at = NOW()
                WHERE task_id = ?')->execute([
                    $data['title'], $data['description'], $data['category'], $data['priority'],
                    $data['difficulty'], $data['start'], $data['due'], $id,
                ]);
            $query = $this->db->prepare('SELECT tag_id FROM TASK_TAG WHERE task_id = ?');
            $query->execute([$id]);
            $this->syncTags($id, $data['tags'], $query->fetchAll(PDO::FETCH_COLUMN));
            $this->transition($id, $previous, $data['status']);
        });
    }

    public function setArchived(int $id, bool $archive): void
    {
        $this->transaction(function () use ($id, $archive) {
            $this->lockStatus($id);
            $this->db->prepare('UPDATE TASK SET archived_at = IF(?, COALESCE(archived_at, NOW()), NULL)
                WHERE task_id = ?')->execute([(int) $archive, $id]);
        });
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare('DELETE FROM TASK WHERE task_id = ?');
        $query->execute([$id]);
        if (!$query->rowCount()) {
            throw new OutOfBoundsException();
        }
    }

    public function changeSubtask(int $id, ?int $child, string $action, ?string $title): void
    {
        $this->transaction(function () use ($id, $child, $action, $title) {
            $this->lockStatus($id);
            if ($action === 'add') {
                $this->db->prepare('INSERT INTO SUBTASK (task_id, title) VALUES (?, ?)')->execute([$id, $title]);
            } else {
                $check = $this->db->prepare('SELECT subtask_id FROM SUBTASK WHERE task_id = ? AND subtask_id = ? FOR UPDATE');
                $check->execute([$id, $child]);
                if (!$check->fetchColumn()) {
                    throw new OutOfBoundsException();
                }
                $condition = ' WHERE task_id = ? AND subtask_id = ?';
                switch ($action) {
                    case 'rename':
                        $this->db->prepare('UPDATE SUBTASK SET title = ?' . $condition)->execute([$title, $id, $child]);
                        break;
                    case 'complete':
                        $this->db->prepare('UPDATE SUBTASK SET is_completed = 1,
                            completed_at = COALESCE(completed_at, NOW())' . $condition)->execute([$id, $child]);
                        break;
                    case 'reopen':
                        $this->db->prepare('UPDATE SUBTASK SET is_completed = 0, completed_at = NULL' . $condition)->execute([$id, $child]);
                        break;
                    case 'delete':
                        $this->db->prepare('DELETE FROM SUBTASK' . $condition)->execute([$id, $child]);
                        break;
                    default:
                        throw new InvalidArgumentException();
                }
            }
            $this->db->prepare('UPDATE TASK SET updated_at = NOW() WHERE task_id = ?')->execute([$id]);
        });
    }
}
