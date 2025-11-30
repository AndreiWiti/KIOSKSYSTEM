<?php
// admin/seed_super_admin.php
// One-time script to ensure a Super Admin account exists and has the correct role.
// Delete this file after running successfully.

declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

$pdo = get_pdo();

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  window_label VARCHAR(50) DEFAULT NULL,
  role VARCHAR(50) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

$username = 'superadmin';
$plainPassword = 'Dlsp@Admin1'; // change after first login
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password_hash, window_label, role)
        VALUES (:u, :p, NULL, 'superadmin')
        ON DUPLICATE KEY UPDATE role='superadmin'";
$stmt = $pdo->prepare($sql);
$stmt->execute([':u'=>$username, ':p'=>$hash]);

header('Content-Type: text/plain');
echo "Superadmin ensured.\n";
echo "Username: {$username}\n";
echo "Temp password: {$plainPassword}\n";
echo "IMPORTANT: Delete this file after running.\n";
