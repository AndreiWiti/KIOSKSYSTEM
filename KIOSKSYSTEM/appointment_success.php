<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Appointment Booked - iQueue DLSP</title>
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

    .msg-card{margin-top:14px;background:#EEE7CA;color:#0A3C2E;border-radius:32px;border:2px solid #0A3C2E;box-shadow:0 20px 50px rgba(0,0,0,.6);padding:24px 28px;max-width:520px;margin-left:auto;margin-right:auto;text-align:center;}
    .msg-title{font-family:"Playfair Display","Times New Roman",serif;font-size:22px;margin:0 0 10px;color:#1f332d;}
    .msg-text{font-size:14px;line-height:1.6;margin:4px 0;color:#2b3f36;}
    .btn-row{margin-top:14px;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;}
    .btn-main{background:#0D8A58;color:#fff;border:none;border-radius:999px;padding:9px 22px;font-weight:800;font-size:14px;cursor:pointer;box-shadow:0 10px 24px rgba(0,0,0,.4);}
    .btn-ghost{background:#cfe3d4;color:#0A3C2E;border:2px solid #0A3C2E;border-radius:999px;padding:8px 18px;font-size:13px;font-weight:700;cursor:pointer;}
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

      <div class="msg-card">
        <h2 class="msg-title">Booked Successfully!</h2>
        <p class="msg-text">Please proceed to the Registrar's office on your scheduled time.</p>
        <p class="msg-text">Thank you for using iQueue DLSP! Till our next transaction!</p>
        <div class="btn-row">
          <button class="btn-main" type="button" onclick="window.location.href='set_appointment.php'">Book Another</button>
          <button class="btn-ghost" type="button" onclick="window.location.href='home.php'">Home</button>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
