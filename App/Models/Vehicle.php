<?php

namespace App\Models;

use Framework\Core\Model;

class Vehicle extends Model
{
    public const STATUSES = ['Dostupné', 'V servise', 'Mimo prevádzky'];

    protected int $id;
    protected string $name;
    protected int $capacity;
    protected string $status = 'Dostupné';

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

    public function getCapacity(): int
    {
        return $this->capacity;
    }
    public function setCapacity(int $capacity): void
    {
        $this->capacity = $capacity;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getBoxes(): array
    {
        return Box::getAll('vehicle_id = ?', [$this->id], 'code');
    }
}
