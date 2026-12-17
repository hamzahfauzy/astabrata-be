<?php

namespace App\Astabrata;

use RuntimeException;

class InstrumentFileService
{
    private string $storagePath;

    public function __construct()
    {
        // Pastikan direktori ini berada di luar public web root.
        $this->storagePath = dirname(__DIR__, 2) . '/storage/instruments';

        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0750, true);
        }
    }

    public function process(array $files, array $formData): array
    {
        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf'
        ];

        foreach ($files as $group => $fileGroup) {
            if (!isset($fileGroup['name']) || !is_array($fileGroup['name'])) {
                continue;
            }

            foreach ($fileGroup['name'] as $field => $originalName) {
                $error = $fileGroup['error'][$field] ?? UPLOAD_ERR_NO_FILE;

                // Tidak ada file baru, pertahankan data lama.
                if ($error === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if ($error !== UPLOAD_ERR_OK) {
                    throw new RuntimeException(
                        "Upload {$group}[{$field}] gagal."
                    );
                }

                $tmpName = $fileGroup['tmp_name'][$field] ?? '';

                if (!$tmpName || !is_uploaded_file($tmpName)) {
                    throw new RuntimeException('File upload tidak valid.');
                }

                $size = (int) ($fileGroup['size'][$field] ?? 0);

                if ($size > 5 * 1024 * 1024) {
                    throw new RuntimeException('Ukuran file maksimal 5 MB.');
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($tmpName);

                if (!isset($allowedMime[$mime])) {
                    throw new RuntimeException('Format file tidak diizinkan.');
                }

                $extension = $allowedMime[$mime];
                $storedName = bin2hex(random_bytes(16)) . '.' . $extension;

                $destination = $this->storagePath . '/' . $storedName;

                if (!move_uploaded_file($tmpName, $destination)) {
                    throw new RuntimeException('Gagal menyimpan file.');
                }

                $formData[$group][$field] = [
                    'original_name' => $originalName,
                    'stored_name' => $storedName,
                    'mime_type' => $mime,
                    'size' => $size,
                    'path' => 'astabrata/documents/' . $storedName
                ];
            }
        }

        return $formData;
    }
}
