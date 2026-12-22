<?php
final class Task
{
    private array $tags = [];

    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $description,
        public readonly Category $category,
        public readonly Priority $priority,
        public readonly Status $status,
        public readonly Difficulty $difficulty,
        public readonly string $start,
        public readonly ?string $due,
        public readonly string $created,
        public readonly string $updated,
        public readonly ?string $completed,
        public readonly ?string $archived,
        public readonly int $subtaskCount,
        private int $done
    ) {}

    public function addTag(Tag $tag): void
    {
        $this->tags[$tag->id] = $tag;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function isCompleted(): bool
    {
        return $this->status->id === Status::COMPLETED;
    }

    public function isArchived(): bool
    {
        return $this->archived !== null;
    }

    public function hasDueDate(): bool
    {
        return $this->due !== null;
    }

    public function isOverdue(): bool
    {
        return !$this->isArchived() && !$this->isCompleted()
            && $this->status->id !== Status::CANCELLED
            && $this->hasDueDate() && $this->due < date('Y-m-d');
    }

    public function getSubtaskProgress(): int
    {
        return $this->subtaskCount ? (int) round(100 * $this->done / $this->subtaskCount) : 0;
    }
}
