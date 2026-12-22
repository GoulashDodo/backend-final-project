<?php
final class StatisticsRepository
{
    public function __construct(private PDO $db) {}

    public function summary(): array
    {
        $counts = $this->db->query('SELECT status_id, COUNT(*) FROM TASK
            WHERE archived_at IS NULL GROUP BY status_id')->fetchAll(PDO::FETCH_KEY_PAIR);
        $total = array_sum($counts);
        $completed = $counts[Status::COMPLETED] ?? 0;
        return [
            'counts' => $counts,
            'total' => $total,
            'completed' => $completed,
            'percent' => $total ? round(100 * $completed / $total, 2) : 0,
        ];
    }

    public function deadlines(): array
    {
        $query = $this->db->prepare('SELECT task_id, task_title, due_date FROM TASK
            WHERE archived_at IS NULL AND status_id NOT IN (?, ?)
              AND due_date <= CURDATE() + INTERVAL 14 DAY ORDER BY due_date, task_id');
        $query->execute([Status::COMPLETED, Status::CANCELLED]);
        $groups = ['Overdue' => [], 'Due today' => [], 'Upcoming deadlines' => []];
        $today = date('Y-m-d');
        foreach ($query as $row) {
            $group = match ($row['due_date'] <=> $today) {
                -1 => 'Overdue',
                0 => 'Due today',
                1 => 'Upcoming deadlines',
            };
            $groups[$group][] = $row;
        }
        return $groups;
    }

    // Restrict the report and CSV to the same non-archived population.
    private function scope(array $filters): array
    {
        $where = 't.archived_at IS NULL';
        $params = [];
        foreach (['category', 'priority', 'status', 'difficulty'] as $field) {
            if (isset($filters[$field])) {
                $where .= " AND t.{$field}_id = :$field";
                $params[$field] = $filters[$field];
            }
        }
        if (isset($filters['from'])) {
            $where .= ' AND t.created_at >= :start';
            $params['start'] = $filters['from'];
        }
        if (isset($filters['to'])) {
            $where .= ' AND t.created_at <= :end';
            $params['end'] = $filters['to'] . ' 23:59:59';
        }
        return [$where, $params];
    }

    public function report(array $filters): array
    {
        [$where, $params] = $this->scope($filters);
        $query = $this->db->prepare("SELECT COUNT(*) AS total, COUNT(t.completed_at) AS completed,
            COALESCE(SUM(CASE WHEN t.due_date < CURDATE() AND t.status_id NOT IN (:done, :cancel)
                THEN 1 ELSE 0 END), 0) AS overdue,
            COUNT(CASE WHEN DATE(t.completed_at) < t.due_date THEN 1 END) AS early,
            ROUND(AVG(TIMESTAMPDIFF(SECOND, t.created_at, t.completed_at)) / 3600, 2) AS hours,
            MIN(DATE(t.created_at)) AS oldest, MAX(DATE(t.created_at)) AS newest
            FROM TASK t WHERE $where");
        $query->execute($params + ['done' => Status::COMPLETED, 'cancel' => Status::CANCELLED]);
        $summary = $query->fetch();
        $summary['percent'] = $summary['total'] ? round(100 * $summary['completed'] / $summary['total'], 2) : 0;

        $groups = [];
        $colors = [];
        foreach (['status', 'priority', 'category', 'difficulty'] as $field) {
            $table = strtoupper($field);
            $color = $field === 'category' ? 'MAX(c.color)' : 'NULL';
            $query = $this->db->prepare("SELECT c.{$field}_name AS label, COUNT(t.task_id) AS total, $color AS color
                FROM $table c LEFT JOIN TASK t ON c.{$field}_id = t.{$field}_id AND $where
                GROUP BY c.{$field}_id, c.{$field}_name ORDER BY c.{$field}_id");
            $query->execute($params);
            $rows = $query->fetchAll();
            $groups[ucfirst($field)] = array_column($rows, 'total', 'label');
            if ($field === 'category') {
                $colors['Category'] = array_column($rows, 'color', 'label');
            }
        }

        $query = $this->db->prepare("SELECT DATE_FORMAT(t.completed_at, '%Y-%m') AS month_key, COUNT(*)
            FROM TASK t WHERE $where AND t.completed_at IS NOT NULL GROUP BY month_key ORDER BY month_key");
        $query->execute($params);
        $groups['Completion month'] = $query->fetchAll(PDO::FETCH_KEY_PAIR);

        // Each unique task-tag pair counts once for that tag only.
        $query = $this->db->prepare("SELECT g.tag_name, COUNT(*) AS uses_count, MAX(g.color) AS color
            FROM TASK t JOIN TASK_TAG x USING (task_id) JOIN TAG g USING (tag_id)
            WHERE $where GROUP BY g.tag_id, g.tag_name ORDER BY uses_count DESC, g.tag_name LIMIT 10");
        $query->execute($params);
        $tags = $query->fetchAll();
        $groups['Most used tags'] = array_column($tags, 'uses_count', 'tag_name');
        $colors['Most used tags'] = array_column($tags, 'color', 'tag_name');
        return compact('summary', 'groups', 'colors');
    }

    public function exportRows(array $filters): PDOStatement
    {
        [$where, $params] = $this->scope($filters);
        $query = $this->db->prepare("SELECT t.task_id, t.task_title, t.task_desc, c.category_name,
            p.priority_name, s.status_name, d.difficulty_name, t.task_begin_date, t.due_date,
            t.created_at, t.updated_at, t.completed_at
            FROM TASK t JOIN CATEGORY c USING (category_id) JOIN PRIORITY p USING (priority_id)
            JOIN STATUS s USING (status_id) JOIN DIFFICULTY d USING (difficulty_id)
            WHERE $where ORDER BY t.task_id");
        $query->execute($params);
        return $query;
    }
}
