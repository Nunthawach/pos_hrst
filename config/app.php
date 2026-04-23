<?php

return [
    'name' => 'Modern POS',
    'base_url' => rtrim($_ENV['APP_URL'] ?? 'http://localhost:8000', '/'),
    'timezone' => 'Asia/Bangkok',
    'session_name' => 'pos_hrst_session',
];
