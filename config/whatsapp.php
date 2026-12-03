<?php

return [
    // Krishna's partner API for the WhatsApp registration bot.
    'base_url'    => rtrim(env('WA_PARTNER_BASE_URL', 'https://asia-south1-adwaitha-sangamam.cloudfunctions.net/partner'), '/'),
    'api_key'     => env('WA_PARTNER_API_KEY'),

    // Public https root of this site (e.g. https://example.org/asnew/public).
    // WhatsApp downloads the QR from here, so it must be publicly reachable.
    'public_base_url' => rtrim(env('WA_PUBLIC_BASE_URL', ''), '/'),

    'enabled'     => filter_var(env('WA_SYNC_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    // Test mode: comma-separated mobiles. When set, the automatic sync sends
    // passes ONLY to these numbers; everyone else stays pending. Empty = all.
    'send_only_to' => array_values(array_filter(array_map(
        fn ($m) => substr(preg_replace('/\D/', '', $m), -10),
        explode(',', (string) env('WA_SEND_ONLY_TO', ''))
    ))),

    'page_limit'      => 500,
    'max_pages'       => 20,
    'max_attempts'    => 10,
    'retry_after_min' => 5,
    'send_batch'      => 300,
];
