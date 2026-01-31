<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Router.php';

// XAMPP-friendly defaults (no .env required)
// You can still override these by setting server env vars or editing below.
$_ENV['DB_HOST'] ??= '127.0.0.1';
$_ENV['DB_NAME'] ??= 'cbl_site';
$_ENV['DB_USER'] ??= 'root';
$_ENV['DB_PASS'] ??= '';
$_ENV['APP_NAME'] ??= 'CBL';
// APP_URL is used mainly for sitemap.xml; it is auto-detected if empty.
$_ENV['APP_URL'] ??= '';

date_default_timezone_set('Asia/Dhaka');
