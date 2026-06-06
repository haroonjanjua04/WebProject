<?php
// CSC337 Fellowship Portal configuration
// Update these values after importing database/fellowship_portal.sql into MySQL.

define('DB_HOST', 'localhost');
define('DB_NAME', 'fellowship_portal');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'University Fellowship Portal');
define('UPLOAD_DIR', __DIR__ . '/../uploads/applications/');
define('UPLOAD_URL', 'uploads/applications/');

date_default_timezone_set('Asia/Karachi');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
