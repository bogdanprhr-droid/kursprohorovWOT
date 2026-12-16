<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Move an uploaded image into public/uploads/{folder} and return the
     * public-relative path that can be passed to asset().
     */
    public function store(?UploadedFile $file, string $folder): ?string
    {
        if (! $file instanceof UploadedFile) {
            return null;
        }

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $name = $base.'-'.Str::lower(Str::random(8)).'.'.$file->extension();

        $directory = public_path('uploads/'.$folder);

        File::ensureDirectoryExists($directory);

        $file->move($directory, $name);

        return 'uploads/'.$folder.'/'.$name;
    }
}
