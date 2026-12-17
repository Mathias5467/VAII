<?php

namespace App\Models;

use Framework\Core\Model;

class EquipmentPhoto extends Model
{
    protected static ?string $tableName = 'equipment_photos';

    protected int $id;
    protected int $equipment_id;
    protected string $file_name;
    protected ?string $caption = null;
    protected ?int $uploaded_by = null;
    protected string $uploaded_at;

    public function getId(): int { return $this->id; }

    public function getEquipmentId(): int { return $this->equipment_id; }
    public function setEquipmentId(int $equipment_id): void { $this->equipment_id = $equipment_id; }

    public function getFileName(): string { return $this->file_name; }
    public function setFileName(string $file_name): void { $this->file_name = $file_name; }

    public function getCaption(): ?string { return $this->caption; }
    public function setCaption(?string $caption): void { $this->caption = $caption; }

    public function getUploadedBy(): ?int { return $this->uploaded_by; }
    public function setUploadedBy(?int $uploaded_by): void { $this->uploaded_by = $uploaded_by; }

    public function getUploadedAt(): string { return $this->uploaded_at; }
    public function setUploadedAt(string $uploaded_at): void { $this->uploaded_at = $uploaded_at; }
}