<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\Activity;
use App\Support\ImageStore;
use App\Support\MediaUsage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $media = Media::query()
            ->with('uploader')
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('file_name', 'like', $like)->orWhere('alt_text', 'like', $like)
            ))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', compact('media', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:10'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:200'],
        ], [
            'files.required' => 'Please choose at least one image. (If you did, it may be larger than the server upload limit.)',
            'files.max' => 'You can upload up to 10 images at a time.',
            'files.*.mimes' => 'Each file must be a JPG, PNG or WebP image.',
            'files.*.max' => 'Each image must be 5 MB or smaller.',
            'files.*.uploaded' => 'An image could not be uploaded. It may be larger than the server limit.',
        ]);

        $alt = filled($request->input('alt_text')) ? trim((string) $request->input('alt_text')) : null;

        $done = 0;
        $failed = [];

        foreach ($request->file('files') as $file) {
            try {
                ImageStore::upload($file, 'library', $alt);
                $done++;
            } catch (RuntimeException $e) {
                $failed[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
            }
        }

        if ($done > 0) {
            Activity::log('media_uploaded', "Uploaded {$done} image(s) to the media library");
        }

        $response = back();

        if ($done > 0) {
            $response->with('success', $done . ($done === 1 ? ' image uploaded.' : ' images uploaded.'));
        }
        if ($failed) {
            $response->with('error', implode(' | ', $failed));
        }

        return $response;
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:200'],
        ]);

        $media->update(['alt_text' => filled($data['alt_text'] ?? null) ? trim($data['alt_text']) : null]);

        Activity::log('media_updated', "Updated alt text of {$media->file_name}", $media);

        return back()->with('success', 'Alt text saved.');
    }

    public function replace(Request $request, Media $media): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'file.required' => 'Please choose the new image.',
            'file.mimes' => 'The new file must be a JPG, PNG or WebP image.',
            'file.max' => 'The new image must be 5 MB or smaller.',
            'file.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        $folder = explode('/', $media->path)[0];

        try {
            $meta = ImageStore::process($request->file('file'), $folder);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $oldPath = $media->path;
        $oldDisk = $media->disk;

        try {
            DB::transaction(function () use ($media, $meta, $oldPath) {
                $media->update([
                    'file_name' => $meta['file_name'],
                    'path' => $meta['path'],
                    'disk' => ImageStore::DISK,
                    'mime_type' => $meta['mime'],
                    'size' => $meta['size'],
                    'width' => $meta['width'],
                    'height' => $meta['height'],
                ]);

                // Everything that used the old image now uses the new one.
                MediaUsage::repoint($oldPath, $meta['path']);
            });
        } catch (\Throwable $e) {
            Storage::disk(ImageStore::DISK)->delete($meta['path']);
            report($e);

            return back()->with('error', 'The image could not be replaced. Nothing was changed.');
        }

        // Only after everything succeeded is the old file removed.
        Storage::disk($oldDisk)->delete($oldPath);

        Activity::log('media_replaced', "Replaced image {$media->file_name}", $media);

        return back()->with('success', 'Image replaced. Every place that used it now shows the new image.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $usedIn = MediaUsage::find($media->path);

        if ($usedIn) {
            $list = implode(', ', array_slice($usedIn, 0, 5)) . (count($usedIn) > 5 ? ' and ' . (count($usedIn) - 5) . ' more' : '');

            return back()->with('error', "This image is in use and was not deleted. Used in: {$list}. Replace it instead, or remove it from those places first.");
        }

        $name = $media->file_name;
        $media->delete(); // the model also deletes the file from disk

        Activity::log('media_deleted', "Deleted image {$name}");

        return back()->with('success', 'Image deleted.');
    }
}
