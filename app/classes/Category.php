<?php
final readonly class Category
{
    public function __construct(public int $id, public string $name, public ?string $color) {}
}
