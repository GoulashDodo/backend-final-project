<?php
final class CalendarRepository
{
    public function __construct(private PDO $db) {}

    public function month(DateTimeImmutable $first): array
    {
        $query = $this->db->prepare('SELECT task_id, task_title, due_date, status_id
            FROM TASK WHERE archived_at IS NULL AND due_date BETWEEN ? AND ?
            ORDER BY due_date, task_id');
        $query->execute([$first->format('Y-m-01'), $first->format('Y-m-t')]);
        $byDate = [];
        foreach ($query as $row) {
            $byDate[$row['due_date']][] = $row;
        }
        return $byDate;
    }

    public function inProgress(): array
    {
        $query = $this->db->prepare('SELECT task_id, task_title, due_date
            FROM TASK JOIN STATUS USING (status_id)
            WHERE archived_at IS NULL AND status_name = ?
            ORDER BY due_date IS NULL, due_date, task_id');
        $query->execute(['In Progress']);
        return $query->fetchAll();
    }
}
