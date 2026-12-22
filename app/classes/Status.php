<?php
final readonly class Status
{
    public const PENDING = 1;
    public const IN_PROGRESS = 2;
    public const COMPLETED = 3;
    public const CANCELLED = 4;

    public function __construct(public int $id, public string $name) {}
}
