<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forgot Password - DLSP Registrar Kiosk</title>
  <link rel="icon" type="image/jpeg" href="favicon.php" />
  <link rel="shortcut icon" type="image/jpeg" href="favicon.php" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    body.kiosk {
      background: url('assets/images/university-entrance.png');
      background-size: cover;
      background-position: center center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #0A3C2E;
    }
    .bg-overlay { position: fixed; inset: 0; pointer-events: none; background: linear-gradient(180deg, rgba(5,31,24,0.85) 0%, rgba(5,31,24,0.55) 22%, rgba(5,31,24,0.00) 48%); }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; min-height: 100vh; }

    .forgot-card { background:#EEE7CA; border:2px solid #0A3C2E; border-radius: 32px; width:100%; max-width: 760px; box-shadow: 0 26px 44px rgba(0,0,0,.45); margin: 18px auto 0 auto; }
    .forgot-inner { padding: 22px 26px 24px 26px; }
    .forgot-title { margin: 0; font-size: 22px; font-weight: 900; color:#0A3C2E; }
    .forgot-sub { margin: 6px 0 14px 0; color:#314d43; }
    .forgot-input { width:100%; border-radius:999px; border:2px solid #0A3C2E; background:#cfe3d7; color:#0A3C2E; padding:12px 14px; font-size:16px; box-shadow: 0 4px 8px rgba(0,0,0,.2) inset, 0 6px 12px rgba(0,0,0,.18); }
    .forgot-actions { display:flex; justify-content:center; }
    .forgot-send { border-radius:999px; padding:10px 26px; font-weight:800; cursor:pointer; border:2px solid #0A3C2E; background:#0A3C2E; color:#fff; box-shadow:0 10px 18px rgba(0,0,0,.38); }
    .brand { display:flex; align-items:center; justify-content:center; gap:14px; padding-top:70px; margin-bottom: 8px; }
    .brand img{ width:54px; height:54px; border-radius:50%; aspect-ratio:1/1; object-fit:cover; flex:0 0 auto; border:none; background:transparent; clip-path: circle(50% at 50% 50%);
      /* Create white ring + green ring without changing element size */
      box-shadow:
        0 0 0 3px #ffffff,   /* inner white ring */
        0 0 0 5px #0A3C2E,   /* outer green ring */
        0 2px 6px rgba(0,0,0,.28); /* soft drop shadow */
    }
    .brand-text{ display:flex; flex-direction:column; }
    .brand-text h1{ margin:0; font-size:46px; font-weight:800; color:#e9f3f0; text-shadow:0 2px 6px rgba(0,0,0,.35); }
    .brand-text p{ margin:4px 0 0 0; font-size:18px; color:#b9c7cf; text-shadow:0 1px 3px rgba(0,0,0,.28); }
  </style>
</head>
<body class="kiosk">
  <div class="bg-overlay"></div>
  <div class="container">
    <header class="brand">
      <img src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
      <div class="brand-text">
        <h1>iQueue DLSP</h1>
        <p>Dalubhasaan ng Lungsod ng San Pablo Queuing System</p>
      </div>
    </header>

    <main class="forgot-card" role="region" aria-labelledby="forgotTitle">
      <div class="forgot-inner">
        <h2 id="forgotTitle" class="forgot-title">Forgot&nbsp;&nbsp;password?</h2>
        <div class="forgot-sub">Enter your registered email address and we'll send a link to reset your password.</div>
        <form id="forgotForm">
          <input type="email" class="forgot-input" id="forgotEmail" placeholder="Your email address" required />
          <div class="forgot-actions" style="margin-top:14px;">
            <button type="submit" class="forgot-send">Send Email</button>
          </div>
        </form>
      </div>
    </main>
  </div>
  <script>
    document.getElementById('forgotForm').addEventListener('submit', function(e){
      e.preventDefault();
      const email = (document.getElementById('forgotEmail')||{}).value?.trim();
      if (!email) return;
      alert('If this email exists, a reset link will be sent.');
      window.location.href = 'login.php';
    });
  </script>
</body>
</html>
