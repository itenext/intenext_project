<?php

namespace App\Support;

class VideoEmbed
{
    /** Returns a safe embed address for a YouTube or Vimeo link, or null for anything else. */
    public static function from(?string $url): ?string
    {
        $url = trim((string) $url);

        $youtube = [
            '~^https://(?:www\.|m\.)?youtube\.com/watch\?(?:[^#]*&)?v=([A-Za-z0-9_-]{11})(?:[&#].*)?$~',
            '~^https://youtu\.be/([A-Za-z0-9_-]{11})(?:[?#].*)?$~',
            '~^https://(?:www\.)?youtube\.com/embed/([A-Za-z0-9_-]{11})(?:[?#].*)?$~',
        ];

        foreach ($youtube as $pattern) {
            if (preg_match($pattern, $url, $m)) {
                return 'https://www.youtube-nocookie.com/embed/' . $m[1];
            }
        }

        if (preg_match('~^https://(?:www\.)?vimeo\.com/(\d{5,12})(?:/([A-Za-z0-9]{6,20}))?(?:[?#].*)?$~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . (! empty($m[2]) ? '?h=' . $m[2] : '');
        }

        return null;
    }
}
