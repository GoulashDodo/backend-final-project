<?php
final readonly class Tag
{
    public function __construct(public int $id, public string $name, public ?string $color) {}
}
