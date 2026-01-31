<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
session_destroy();
redirect(admin_url('login.php'));
