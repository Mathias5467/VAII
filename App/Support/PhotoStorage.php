<?php

namespace App\Support;

use Framework\Http\UploadedFile;

class PhotoStorage
{
    public const MAX_SIZE = 2 * 1024 * 1024;

    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function directory(): string
    {
        return dirname(__DIR__, 2) . '/storage/photos';
    }

    public static function path(string $fileName): string
    {
        return self::directory() . '/' . basename($fileName);
    }

    public static function mimeOf(string $fileName): string
    {
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);

        return array_search($extension, self::TYPES, true) ?: 'application/octet-stream';
    }

    public static function validate(?UploadedFile $file): ?string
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

    public static function save(UploadedFile $file): string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getFileTempPath());
        $fileName = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];

        if (!is_dir(self::directory()) && !mkdir(self::directory(), 0775, true)) {
            throw new \RuntimeException('Priečinok pre fotografie sa nepodarilo vytvoriť.');
        }

        if (!$file->store(self::path($fileName))) {
            throw new \RuntimeException('Súbor sa nepodarilo uložiť.');
        }

        return $fileName;
    }

    public static function delete(string $fileName): void
    {
        $path = self::path($fileName);
        if (is_file($path)) {
            unlink($path);
        }
    }
}