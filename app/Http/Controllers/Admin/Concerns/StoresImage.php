<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait StoresImage
{
    /**
     * Uploads the file in $field (if one was chosen) through ImageStore and returns its path.
     * Throws RuntimeException when the image is not valid.
     */
    protected function storeImage(Request $request, string $field, string $folder, string $alt): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        return ImageStore::upload($request->file($field), $folder, Str::limit($alt, 200, ''))->path;
    }
}
