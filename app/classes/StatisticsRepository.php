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

    public function recent(): array
    {
        return $this->db->query('SELECT task_id, task_title, created_at FROM TASK
            WHERE archived_at IS NULL ORDER BY created_at DESC, task_id DESC LIMIT 5')->fetchAll();
    }
}
