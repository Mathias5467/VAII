<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\Http\UploadedFile;

class EquipmentPhoto extends Model
{
    public const MAX_SIZE = 2 * 1024 * 1024;

    public const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    protected static ?string $tableName = 'equipment_photos';

    protected int $id;
    protected int $equipment_id;
    protected string $file_name;
    protected ?string $caption = null;
    protected ?int $uploaded_by = null;
    protected string $uploaded_at;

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

    public function getFileName(): string
    {
        return $this->file_name;
    }
    public function setFileName(string $file_name): void
    {
        $this->file_name = $file_name;
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }
    public function setCaption(?string $caption): void
    {
        $this->caption = $caption;
    }

    public function setUploadedBy(?int $uploaded_by): void
    {
        $this->uploaded_by = $uploaded_by;
    }

    public function setUploadedAt(string $uploaded_at): void
    {
        $this->uploaded_at = $uploaded_at;
    }

    public static function directory(): string
    {
        return dirname(__DIR__, 2) . '/storage/photos';
    }

    public function getPath(): string
    {
        return self::directory() . '/' . basename($this->file_name);
    }

    public function getMime(): string
    {
        $extension = pathinfo($this->file_name, PATHINFO_EXTENSION);

        return array_search($extension, self::TYPES, true) ?: 'application/octet-stream';
    }

    public static function validateUpload(?UploadedFile $file): ?string
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return 'Vyberte súbor.';
        }

        $tooBig = in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
        if ($tooBig || $file->getSize() > self::MAX_SIZE) {
            return 'Súbor je príliš veľký (najviac 2 MB).';
        }

        if (!$file->isOk()) {
            return 'Súbor sa nepodarilo nahrať.';
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getFileTempPath());
        if (!isset(self::TYPES[$mime]) || getimagesize($file->getFileTempPath()) === false) {
            return 'Povolené sú len obrázky JPG, PNG alebo WEBP.';
        }

        return null;
    }

    public static function storeUpload(UploadedFile $file): string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getFileTempPath());
        $fileName = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];

        if (!is_dir(self::directory()) && !mkdir(self::directory(), 0775, true)) {
            throw new \RuntimeException('Priečinok pre fotografie sa nepodarilo vytvoriť.');
        }

        if (!$file->store(self::directory() . '/' . $fileName)) {
            throw new \RuntimeException('Súbor sa nepodarilo uložiť.');
        }

        return $fileName;
    }

    public function delete(): void
    {
        if (is_file($this->getPath())) {
            unlink($this->getPath());
        }

        parent::delete();
    }
}
