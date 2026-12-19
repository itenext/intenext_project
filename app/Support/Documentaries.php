<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Documentaries list from config/documentaries.php.
 * If a title is left blank there, it is fetched once from YouTube and cached.
 */
class Documentaries
{
    public static function all(): Collection
    {
        return collect(config('documentaries.items', []))
            ->values()
            ->map(function ($d, $i) {
                $id = self::videoId($d['url'] ?? '');
                if (!$id) {
                    return null;
                }

                $title = trim((string) ($d['title'] ?? '')) ?: self::fetchTitle($id);
                if (!$title) {
                    return null; // title nahi mila, abhi hide (baad mein dobara try hoga)
                }

                return array_merge($d, ['id' => $id, 'i' => $i, 'title' => $title]);
            })
            ->filter()
            ->values();
    }

    public static function videoId(?string $url): ?string
    {
        return preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', (string) $url, $m)
            ? $m[1]
            : null;
    }

    protected static function fetchTitle(string $id): ?string
    {
        $key = 'yt_title_' . $id;

        if ($cached = Cache::get($key)) {
            return $cached;
        }
        if (Cache::has($key . '_fail')) {
            return null; // pichli koshish fail hui, 10 minute baad dobara
        }

        try {
            $res = Http::timeout(5)->get('https://www.youtube.com/oembed', [
                'url' => 'https://www.youtube.com/watch?v=' . $id,
                'format' => 'json',
            ]);

            if ($res->successful() && filled($res->json('title'))) {
                Cache::forever($key, $res->json('title'));
                return $res->json('title');
            }
        } catch (\Throwable $e) {
            // ignore
        }

        Cache::put($key . '_fail', 1, 600);
        return null;
    }
}
