<?php

namespace App\Support;

class Icons
{
    /**
     * Icons an editor may choose. Every icon here is also loaded in resources/js/app.js,
     * so it always shows on the public site. To offer a new icon, add it in BOTH places.
     */
    public const CHOICES = [
        'code' => 'Code',
        'globe' => 'Globe / Web',
        'megaphone' => 'Megaphone / Marketing',
        'palette' => 'Palette / Design',
        'radio' => 'Radio / Communication',
        'landmark' => 'Landmark / Government',
        'graduation-cap' => 'Education',
        'heart-pulse' => 'Healthcare',
        'sprout' => 'Agriculture',
        'store' => 'Store / Retail',
        'shopping-cart' => 'Shopping cart',
        'building-2' => 'Building',
        'hotel' => 'Hotel',
        'factory' => 'Factory',
        'rocket' => 'Rocket / Startup',
        'hand-heart' => 'Care / NGO',
        'users' => 'People',
        'badge-check' => 'Badge',
        'layers' => 'Layers',
        'life-buoy' => 'Support',
        'shield-check' => 'Security',
        'sparkles' => 'Sparkles',
        'star' => 'Star',
        'map-pin' => 'Location',
        'message-circle' => 'Chat',
        'award' => 'Award / Certificate',
        'book-open' => 'Book',
        'calendar' => 'Calendar',
        'clock' => 'Clock',
        'cloud' => 'Cloud',
        'compass' => 'Compass / Guidance',
        'trending-up' => 'Growth / Analytics',
        'video' => 'Video',
    ];

    public static function keys(): array
    {
        return array_keys(self::CHOICES);
    }
}
