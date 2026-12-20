<?php

namespace App\Models;

use Framework\Core\Model;

class EquipmentService extends Model
{
    protected static ?string $tableName = 'equipment_service';

    protected int $id;
    protected int $equipment_id;
    protected string $description;
    protected string $date_from;
    protected ?string $date_to = null;
    protected ?string $cost = null;
    protected ?int $user_id = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function getEquipmentId(): int
    {
        return $this->equipment_id;
    }
    public function setEquipmentId(int $equipment_id): void
    {
        $this->equipment_id = $equipment_id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDateFrom(): string
    {
        return $this->date_from;
    }
    public function setDateFrom(string $date_from): void
    {
        $this->date_from = $date_from;
    }

    public function getDateTo(): ?string
    {
        return $this->date_to;
    }
    public function setDateTo(?string $date_to): void
    {
        $this->date_to = $date_to;
    }

    public function getCost(): ?string
    {
        return $this->cost;
    }
    public function setCost(?string $cost): void
    {
        $this->cost = $cost;
    }

    public function setUserId(?int $user_id): void
    {
        $this->user_id = $user_id;
    }
}
