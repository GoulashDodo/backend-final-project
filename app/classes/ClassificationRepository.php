<?php
final class ClassificationRepository
{
    private string $table;
    private string $key;
    private string $nameColumn;

    public function __construct(private PDO $db, string $kind)
    {
        // Only these identifiers may be interpolated. All values are bound.
        [$this->table, $this->key, $this->nameColumn] = match ($kind) {
            'category' => ['CATEGORY', 'category_id', 'category_name'],
            'tag' => ['TAG', 'tag_id', 'tag_name'],
        };
    }

    public function withCounts(): array
    {
        $join = $this->table === 'CATEGORY'
            ? 'LEFT JOIN TASK t ON t.category_id = c.category_id'
            : 'LEFT JOIN TASK_TAG x ON x.tag_id = c.tag_id LEFT JOIN TASK t ON t.task_id = x.task_id';
        $rows = $this->db->query("SELECT c.{$this->key} AS id, c.{$this->nameColumn} AS label, c.color,
                COUNT(t.task_id) AS total, COUNT(t.archived_at) AS archived
            FROM {$this->table} c $join
            GROUP BY c.{$this->key}, c.{$this->nameColumn}, c.color
            ORDER BY label");
        $items = [];
        foreach ($rows as $row) {
            $item = $this->table === 'CATEGORY'
                ? new Category($row['id'], $row['label'], $row['color'])
                : new Tag($row['id'], $row['label'], $row['color']);
            $items[] = [$item, (int) $row['total'], (int) $row['archived']];
        }
        return $items;
    }

    public function save(?int $id, string $name, ?string $color): void
    {
        if ($id === null) {
            $this->db->prepare("INSERT INTO {$this->table} ({$this->nameColumn}, color)
                VALUES (?, ?)")->execute([$name, $color]);
            return;
        }
        $query = $this->db->prepare("UPDATE {$this->table} SET {$this->nameColumn} = ?, color = ?
            WHERE {$this->key} = ?");
        $query->execute([$name, $color, $id]);
        if (!$query->rowCount()) {
            // An unchanged edit also reports zero affected rows.
            $check = $this->db->prepare("SELECT 1 FROM {$this->table} WHERE {$this->key} = ?");
            $check->execute([$id]);
            if (!$check->fetchColumn()) {
                throw new OutOfBoundsException();
            }
        }
    }

    public function delete(int $id): void
    {
        // Foreign keys restrict category removal and cascade only tag links.
        $query = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->key} = ?");
        $query->execute([$id]);
        if (!$query->rowCount()) {
            throw new OutOfBoundsException();
        }
    }
}
