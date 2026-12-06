<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BuktiTransaksiService
{
    public const DIRECTORY = 'bukti-transaksi';
    public const DISK = 'public';

    public function simpan(UploadedFile $file, ?string $oldPath = null): string
    {
        if ($oldPath) {
            $this->hapus($oldPath);
        }

        return $file->store(self::DIRECTORY, self::DISK);
    }

    public function hapus(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $disk = Storage::disk(self::DISK);
        if ($disk->exists($path)) {
            return $disk->delete($path);
        }

        return false;
    }

    public function info(string $path): array
    {
        $disk = Storage::disk(self::DISK);

        return [
            'filename' => basename($path),
            'path' => $path,
            'url' => $disk->url($path),
            'size_bytes' => $disk->size($path),
            'mime_type' => $disk->mimeType($path),
            'last_modified' => date('Y-m-d H:i:s', $disk->lastModified($path)),
        ];
    }
}
