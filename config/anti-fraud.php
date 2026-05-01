<?php

return [

    'duplicate_window_hours' => env('ANTIFRAUD_DUPLICATE_WINDOW_HOURS', 24),

    'ip_rate_limit' => [
        'reject_threshold_per_minute'  => env('ANTIFRAUD_IP_REJECT_THRESHOLD', 30),
        'captcha_threshold_per_minute' => env('ANTIFRAUD_IP_CAPTCHA_THRESHOLD', 15),
        'auto_block_duration_minutes'  => env('ANTIFRAUD_IP_AUTOBLOCK_MINUTES', 5),
    ],

    'candidate_under_attack' => [
        'votes_per_minute_threshold' => env('ANTIFRAUD_CANDIDATE_THRESHOLD', 200),
    ],

    'suspicious_user_agents' => [
        '/curl\//i',
        '/wget\//i',
        '/python-requests/i',
        '/scrapy/i',
        '/spider/i',
        '/\bbot\b/i',
        '/headless/i',
        '/phantomjs/i',
        '/httpclient/i',
    ],

];
