<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'Printova',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    'timezone' => 'Africa/Cairo',
    'locale' => 'ar',
    'upload_max_size_mb' => (int)($_ENV['UPLOAD_MAX_FILESIZE_MB'] ?? 50),
    'allowed_3d_extensions' => ['stl', 'obj', '3mf'],
    'allowed_image_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
];
