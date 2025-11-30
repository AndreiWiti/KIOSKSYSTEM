<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';

$pdo = get_pdo();
$ref = trim((string)($_GET['ref'] ?? ''));
$appt = null;
if ($ref !== '') {
  $stmt = $pdo->prepare('SELECT * FROM appointments WHERE ref_code=? LIMIT 1');
  $stmt->execute([$ref]);
  $appt = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Your Appointment - iQueue DLSP</title>
  <link rel="stylesheet" href="assets/css/landing.css" />
  <style>
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;background:#0b2b22;color:#f7f3df;}
    .hero-wrap{position:relative;min-height:100vh;background:linear-gradient(180deg,#0b2b22,#0b2b22 45%,#0A3C2E 100%);}    
    .hero-bg{position:absolute;inset:0;background:url('assets/images/university-entrance.png') center/cover no-repeat;opacity:.32;pointer-events:none;}
    .hero-inner{position:relative;z-index:1;max-width:900px;margin:0 auto;padding:30px 16px 40px;}
    .brand-top{text-align:center;color:#f7f3df;margin-bottom:20px;}
    .brand-top-logo{width:80px;height:80px;border-radius:50%;background:url('assets/images/441281302_977585947490493_7271137553168216114_n.jpg') center/cover no-repeat;border:3px solid rgba(255,255,255,.9);margin:0 auto 10px;box-shadow:0 8px 24px rgba(0,0,0,.45);}
    .brand-top-title{font-family:"Playfair Display","Times New Roman",serif;font-size:30px;margin:0;}
    .brand-top-sub{font-size:13px;opacity:.9;}

    .appt-card{margin-top:14px;background:#EEE7CA;color:#0A3C2E;border-radius:32px;border:2px solid #0A3C2E;box-shadow:0 20px 50px rgba(0,0,0,.6);padding:20px 24px;max-width:520px;margin-left:auto;margin-right:auto;}
    .appt-card h2{font-family:"Playfair Display","Times New Roman",serif;font-size:22px;text-align:center;margin:0 0 10px;color:#1f332d;}
    .appt-lines{font-size:14px;line-height:1.6;margin-bottom:14px;}
    .appt-lines strong{font-weight:800;}
    .appt-ref{margin-top:4px;font-size:13px;color:#304239;}
    .btn-row{margin-top:10px;display:flex;justify-content:flex-end;}
    .btn-main{background:#0D8A58;color:#fff;border:none;border-radius:999px;padding:9px 22px;font-weight:800;font-size:14px;cursor:pointer;box-shadow:0 10px 24px rgba(0,0,0,.4);}
    .btn-ghost{background:#cfe3d4;color:#0A3C2E;border:2px solid #0A3C2E;border-radius:999px;padding:8px 18px;font-size:13px;font-weight:700;cursor:pointer;margin-left:8px;}
    .note{font-size:12px;color:#f5f0d7;margin-top:14px;text-align:center;max-width:520px;margin-left:auto;margin-right:auto;}
  </style>
</head>
<body>
  <section class="hero-wrap">
    <div class="hero-bg"></div>
    <div class="hero-inner">
      <div class="brand-top">
        <div class="brand-top-logo"></div>
        <h1 class="brand-top-title">iQueue DLSP</h1>
        <div class="brand-top-sub">Dalubhasaan ng Lungsod ng San Pablo Queuing System</div>
      </div>

      <div class="appt-card">
        <h2>Your Appointment</h2>
        <?php if ($appt): ?>
          <div class="appt-lines">
            <div><strong>Name:</strong> <?= htmlspecialchars((string)$appt['full_name']) ?></div>
            <div><strong>Student ID:</strong> <?= htmlspecialchars((string)($appt['student_id'] ?? 'N/A')) ?></div>
            <div><strong>Program/Year:</strong> <?= htmlspecialchars((string)($appt['program'] ?? '')) ?></div>
            <div><strong>Document Request:</strong> <?= htmlspecialchars((string)$appt['transaction_type']) ?></div>
            <div><strong>Date:</strong> <?= htmlspecialchars((string)$appt['appt_date']) ?></div>
            <div><strong>Time:</strong> <?= htmlspecialchars((string)$appt['time_slot']) ?></div>
          </div>
          <div class="appt-ref"><strong>Reference:</strong> <?= htmlspecialchars((string)$appt['ref_code']) ?></div>
          <div class="btn-row">
            <button class="btn-main" type="button" onclick="window.location.href='appointment_success.php'">Book Now</button>
          </div>
        <?php else: ?>
          <p style="text-align:center;color:#2a3c34;margin:8px 0 0;">Appointment not found or reference is missing.</p>
          <div class="btn-row" style="margin-top:16px;">
            <button class="btn-main" type="button" onclick="window.location.href='set_appointment.php'">Back to Set Appointment</button>
          </div>
        <?php endif; ?>
      </div>

      <div class="note">
        Please arrive on time and prepare all required documents. Your request will be prepared for your visit, but you will still need to get a queue number upon arrival at the registrar.
      </div>
    </div>
  </section>
</body>
</html>
