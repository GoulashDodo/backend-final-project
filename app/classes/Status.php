<?php
final readonly class Status
{
    public const COMPLETED = 3;
    public const CANCELLED = 4;

    public function __construct(public int $id, public string $name) {}
}
