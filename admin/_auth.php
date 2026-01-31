<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/models.php';

function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        redirect(admin_url('login.php'));
    }
}
