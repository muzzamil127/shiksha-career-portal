<?php
define('APP_NAME', 'Shiksha Career Portal');
define('APP_VERSION', '2.0.0');
define('APP_BASE_URL', rtrim(getenv('APP_URL') ?: '', '/'));

// Database — set via environment variables on production
define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')    ?: 'career_counseling');
define('DB_USER',    getenv('DB_USER')    ?: 'root');
define('DB_PASS',    getenv('DB_PASS')    ?: '');
define('DB_CHARSET', 'utf8mb4');

// Uploads
define('UPLOAD_DIR',        __DIR__ . '/../uploads/resources/');
define('UPLOAD_URL',        APP_BASE_URL . '/uploads/resources/');
define('MAX_FILE_SIZE',     20 * 1024 * 1024);
define('ALLOWED_EXT',       ['pdf', 'doc', 'docx', 'ppt', 'pptx']);

// Session
define('SESSION_LIFETIME',  3600);
