<?php

return [
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', '/settings/google/callback'),
    ],
    'google_sheets' => [
        'range' => env('GOOGLE_SHEETS_RANGE', 'Sheet1!A:F'),
    ],
];
