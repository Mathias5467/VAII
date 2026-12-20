<?php

namespace App\Models;

use Framework\Core\Model;

class Category extends Model
{
    protected int $id;
    protected string $name;
    protected string $description = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getEquipmentCount(): int
    {
        return Equipment::getCount('category_id = ?', [$this->id]);
    }
}
