<?php

namespace App\Services\Photo;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PhotoStorageService
{
    public function __construct(private readonly string $rawDisk = 'local')
    {
    }

    public function storeRaw(UploadedFile $file, string $folder = 'profiles_raw'): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $name      = Str::uuid()->toString() . '.' . strtolower($extension);

        return $file->storeAs($folder, $name, $this->rawDisk);
    }
}
