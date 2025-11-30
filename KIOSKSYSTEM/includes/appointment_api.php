<?php
// includes/appointment_api.php

declare(strict_types=1);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = get_pdo();

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS appointments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ref_code VARCHAR(32) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  student_id VARCHAR(50) NULL,
  program VARCHAR(120) NULL,
  email VARCHAR(150) NOT NULL,
  contact VARCHAR(60) NOT NULL,
  transaction_type VARCHAR(120) NOT NULL,
  notes TEXT NULL,
  appt_date DATE NOT NULL,
  time_slot VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_ref (ref_code),
  KEY idx_date_slot (appt_date, time_slot)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$action = (string)($_GET['action'] ?? '');

function json_out($payload, int $code = 200): void{
  http_response_code($code);
  echo json_encode($payload);
  exit;
}

try{
  if ($action === 'create'){
    $full = trim((string)($_POST['full_name'] ?? ''));
    $sid  = trim((string)($_POST['student_id'] ?? ''));
    $prog = trim((string)($_POST['program'] ?? ''));
    $email= trim((string)($_POST['email'] ?? ''));
    $contact = trim((string)($_POST['contact'] ?? ''));
    $txn  = trim((string)($_POST['transaction_type'] ?? ''));
    $notes= trim((string)($_POST['notes'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $slot = trim((string)($_POST['time_slot'] ?? ''));

    if ($full === '' || $email === '' || $txn === '' || $date === '' || $slot === ''){
      json_out(['ok'=>false,'error'=>'missing_fields'],400);
    }

    if ($contact === ''){
      $contact = 'N/A';
    }

    $d = \DateTime::createFromFormat('Y-m-d',$date) ?: null;
    if (!$d){ json_out(['ok'=>false,'error'=>'invalid_date'],400); }

    $today = new \DateTime('today');
    if ($d < $today){ json_out(['ok'=>false,'error'=>'past_date_not_allowed'],400); }

    $cap = 30; // max appointments per slot
    $check = $pdo->prepare('SELECT COUNT(*) AS c FROM appointments WHERE appt_date=? AND time_slot=?');
    $check->execute([$date,$slot]);
    $count = (int)($check->fetch()['c'] ?? 0);
    if ($count >= $cap){
      json_out(['ok'=>false,'error'=>'slot_full'],409);
    }

    $ref = 'APPT-' . strtoupper(substr(bin2hex(random_bytes(6)),0,8));

    $stmt = $pdo->prepare('INSERT INTO appointments (ref_code,full_name,student_id,program,email,contact,transaction_type,notes,appt_date,time_slot) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$ref,$full,$sid,$prog,$email,$contact,$txn,$notes,$date,$slot]);

    // TODO: integrate real email/SMS provider here.

    json_out(['ok'=>true,'ref'=>$ref]);
  }

  if ($action === 'slip'){
    $ref = trim((string)($_GET['ref'] ?? ''));
    if ($ref === ''){
      http_response_code(400);
      echo 'Missing reference code.';
      exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM appointments WHERE ref_code=? LIMIT 1');
    $stmt->execute([$ref]);
    $row = $stmt->fetch();
    if (!$row){
      http_response_code(404);
      echo 'Appointment not found.';
      exit;
    }

    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="appointment_'.$ref.'.txt"');
    echo "DLSP Registrar Appointment Slip\n";
    echo "Reference: {$row['ref_code']}\n";
    echo "Name: {$row['full_name']}\n";
    echo "Student ID: {$row['student_id']}\n";
    echo "Program: {$row['program']}\n";
    echo "Email: {$row['email']}\n";
    echo "Contact: {$row['contact']}\n";
    echo "Transaction: {$row['transaction_type']}\n";
    echo "Date: {$row['appt_date']}\n";
    echo "Time: {$row['time_slot']}\n";
    echo "Status: {$row['status']}\n";
    exit;
  }

  json_out(['ok'=>false,'error'=>'unknown_action'],400);
}catch(Throwable $e){
  json_out(['ok'=>false,'error'=>$e->getMessage()],500);
}
