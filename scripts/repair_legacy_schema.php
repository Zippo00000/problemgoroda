<?php

$host = 'MySQL-8.0';
$db = 'problemgorod';
$user = 'root';
$pass = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $stmt->execute([$table]);

    return (bool) $stmt->fetchColumn();
}

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?');
    $stmt->execute([$table, $column]);

    return (bool) $stmt->fetchColumn();
}

if (!tableExists($pdo, 'categories')) {
    $pdo->exec('CREATE TABLE categories (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL UNIQUE,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
}

foreach ([
    'Ремонт дорог',
    'Ремонт детских площадок',
    'Ремонт зданий и сооружений',
    'Уборка мусора',
] as $name) {
    $stmt = $pdo->prepare('INSERT IGNORE INTO categories (name, created_at, updated_at) VALUES (?, NOW(), NOW())');
    $stmt->execute([$name]);
}

if (!columnExists($pdo, 'users', 'is_admin')) {
    $pdo->exec('ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER password');
}

$adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE login = 'admin'")->fetchColumn();
if (!$adminExists) {
    $password = password_hash('adminWSR', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO users (fio, login, email, password, is_admin, created_at, updated_at) VALUES (?, ?, ?, ?, 1, NOW(), NOW())');
    $stmt->execute(['Администратор Системы Портала', 'admin', 'admin@example.com', $password]);
} else {
    $pdo->exec("UPDATE users SET is_admin = 1 WHERE login = 'admin'");
}

if (columnExists($pdo, 'applications', 'statement') && !columnExists($pdo, 'applications', 'title')) {
    $pdo->exec('ALTER TABLE applications CHANGE statement title VARCHAR(255) NOT NULL');
}

if (columnExists($pdo, 'applications', 'descriptions') && !columnExists($pdo, 'applications', 'description')) {
    $pdo->exec('ALTER TABLE applications CHANGE descriptions description TEXT NOT NULL');
}

$applicationColumns = [
    'user_id' => 'ALTER TABLE applications ADD COLUMN user_id BIGINT UNSIGNED NULL AFTER id',
    'category_id' => 'ALTER TABLE applications ADD COLUMN category_id BIGINT UNSIGNED NULL AFTER user_id',
    'status' => "ALTER TABLE applications ADD COLUMN status VARCHAR(255) NOT NULL DEFAULT 'Новая' AFTER description",
    'photo_before' => 'ALTER TABLE applications ADD COLUMN photo_before VARCHAR(255) NULL AFTER status',
    'photo_after' => 'ALTER TABLE applications ADD COLUMN photo_after VARCHAR(255) NULL AFTER photo_before',
    'resolved_at' => 'ALTER TABLE applications ADD COLUMN resolved_at TIMESTAMP NULL DEFAULT NULL AFTER photo_after',
];

foreach ($applicationColumns as $column => $sql) {
    if (!columnExists($pdo, 'applications', $column)) {
        $pdo->exec($sql);
    }
}

$defaultCategoryId = $pdo->query('SELECT id FROM categories ORDER BY id ASC LIMIT 1')->fetchColumn();
if ($defaultCategoryId) {
    $stmt = $pdo->prepare('UPDATE applications SET category_id = ? WHERE category_id IS NULL');
    $stmt->execute([$defaultCategoryId]);
}

echo "Schema repaired.\n";
