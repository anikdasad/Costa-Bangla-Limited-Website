<?php
declare(strict_types=1);

function site_settings(): array {
    $pdo = Database::pdo();
    $row = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
    return $row ?: [
        'site_name' => env('APP_NAME', 'Website'),
        'tagline' => 'Business Advisory & Legal Consultancy',
        'phone' => '',
        'email' => '',
        'address' => '',
        'whatsapp' => '',
        'facebook' => '',
        'linkedin' => '',
    ];
}

function all_services(): array {
    return Database::pdo()->query("SELECT * FROM services WHERE status='published' ORDER BY sort_order ASC, id DESC")->fetchAll();
}

function find_service_by_slug(string $slug): ?array {
    $stmt = Database::pdo()->prepare("SELECT * FROM services WHERE slug=? AND status='published' LIMIT 1");
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function all_clients(): array {
    return Database::pdo()->query("SELECT * FROM clients WHERE status='published' ORDER BY sort_order ASC, id DESC")->fetchAll();
}

function posts_latest(int $limit = 9): array {
    $stmt = Database::pdo()->prepare("SELECT * FROM posts WHERE status='published' ORDER BY published_at DESC, id DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function find_post_by_slug(string $slug): ?array {
    $stmt = Database::pdo()->prepare("SELECT * FROM posts WHERE slug=? AND status='published' LIMIT 1");
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function create_contact(array $data): void {
    $stmt = Database::pdo()->prepare("INSERT INTO contacts (name,email,phone,subject,message,created_at,ip) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([
        $data['name'], $data['email'], $data['phone'], $data['subject'], $data['message'],
        date('Y-m-d H:i:s'), $data['ip']
    ]);
}
