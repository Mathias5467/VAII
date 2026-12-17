<?php

namespace App\Support;

use Framework\Http\Responses\Response;

class FileResponse extends Response
{
    public function __construct(private string $path, private string $mime)
    {
    }

    protected function generate(): void
    {
        header('Content-Type: ' . $this->mime);
        header('Content-Length: ' . filesize($this->path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=86400');
        readfile($this->path);
    }
}