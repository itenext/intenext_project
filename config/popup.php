<?php

return [
    // Set WELCOME_POPUP=false in .env to switch the popup off.
    'enabled' => (bool) env('WELCOME_POPUP', true),

    // Seconds after the page loads before the popup appears.
    'delay' => (int) env('WELCOME_POPUP_DELAY', 3),

    // Seconds before it closes by itself. 0 = never closes by itself.
    'autoclose' => (int) env('WELCOME_POPUP_AUTOCLOSE', 12),

    // A visitor who has seen it will not see it again for this many hours.
    'cooldown_hours' => (int) env('WELCOME_POPUP_COOLDOWN_HOURS', 24),
];
