<?php
/**
 * Simple config for XAMPP / shared hosting.
 * No .env needed.
 */

return [
    // Database
    'DB_HOST' => '127.0.0.1',
    'DB_NAME' => 'cbl_site',
    'DB_USER' => 'root',
    'DB_PASS' => '',

    // URLs
    // If you DON'T use .htaccess / mod_rewrite, keep this false.
    // Then the site will work like: /cbl_site/index.php/about
    'PRETTY_URLS' => false,
];
