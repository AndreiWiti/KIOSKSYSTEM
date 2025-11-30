<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
auth_require();
$user = auth_user();
$name = (string)($user['username'] ?? '');
$window = (string)($user['window_label'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrar Queue Dashboard Profile</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    :root{ --green:#0A3C2E; --paper:#EEE7CA; }
    body.admin{
      background: url('assets/images/university-entrance.png');
      background-size: cover; background-position:center center; background-attachment:fixed; background-repeat:no-repeat; min-height:100vh; margin:0;
      font-family: system-ui,-apple-system, Segoe UI, Roboto, Arial, sans-serif; color: var(--green);
    }
    .hero-grad{ position:fixed; inset:0; pointer-events:none; background:linear-gradient(180deg, rgba(5,31,24,0.85) 0%, rgba(5,31,24,0.55) 22%, rgba(5,31,24,0.00) 48%); }
    .container{ max-width:1100px; margin:0 auto; padding:16px 20px 24px; position:relative; }
    /* Header */
    .top{ display:flex; align-items:center; gap:12px; }
    .brand{ display:flex; align-items:center; gap:12px; color:#e9f3f0; }
    .brand .logo{ width:54px; height:54px; border-radius:50%; object-fit:cover; background:transparent; clip-path:circle(50%);
      box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px var(--green), 0 2px 6px rgba(0,0,0,.28);
    }
    .brand h1{ margin:0; font-family:"Playfair Display","Times New Roman",serif; font-size:28px; font-weight:800; color:#e9f3f0; text-shadow:0 2px 6px rgba(0,0,0,.35); }
    .muted{ margin-top:2px; color:#b9c7cf; text-shadow:0 1px 3px rgba(0,0,0,.28); }

    /* Profile card */
    .card{ background:var(--paper); border:2px solid var(--green); border-radius:24px; box-shadow:0 20px 36px rgba(0,0,0,.35); padding:18px; max-width:600px; margin:14px auto 0; }
    .avatar{ width:72px; height:72px; border-radius:50%; background:#0d2f24; border:2px solid #0e6359; box-shadow:0 8px 18px rgba(0,0,0,.35); display:grid; place-items:center; color:#fff; font-weight:800; margin:0 auto 10px; }
    .label{ display:block; font-weight:800; color:#456A8F; margin:10px 0 6px 8px; font-size:14px; }
    .input-pill{ width:100%; padding:12px 14px; border-radius:999px; border:2px solid var(--green); background:#cfe3d7; color:var(--green); font-size:15px; }
    .actions{ display:flex; justify-content:center; gap:20px; margin-top:14px; }
    .btn{ border-radius:999px; padding:10px 24px; font-weight:800; cursor:pointer; border:2px solid var(--green); box-shadow:0 10px 18px rgba(0,0,0,.28); }
    .btn.primary{ background:var(--green); color:#fff; }
    .btn.ghost{ background:#cfe3d7; color:var(--green); }
  </style>
</head>
<body class="admin">
  <div class="hero-grad"></div>
  <div class="container">
    <header class="top">
      <div class="brand">
        <img class="logo" src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
        <div>
          <h1>Registrar Queue Dashboard Profile</h1>
          <div id="stats" class="muted">Served today: — • Avg time: —</div>
        </div>
      </div>
    </header>

    <main class="card" role="region" aria-labelledby="profileTitle">
      <div class="avatar" title="Window Admin">WA</div>
      <label class="label" for="name">Name</label>
      <input id="name" class="input-pill" type="text" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" readonly />
      <label class="label" for="dept">Department</label>
      <input id="dept" class="input-pill" type="text" value="<?php echo htmlspecialchars($window, ENT_QUOTES, 'UTF-8'); ?>" readonly />
      <div class="actions">
        <a href="change_password.php" class="btn ghost">Change Password</a>
        <a href="logout.php" class="btn primary">Logout</a>
      </div>
    </main>
  </div>
  <script>
    async function getJSON(url){ const r = await fetch(url,{cache:'no-store'}); return await r.json(); }
    async function loadStats(){
      try{ const s = await getJSON('includes/queue.php?action=stats');
        if (s && s.ok){
          document.getElementById('stats').textContent = `Served today: ${s.servedToday} • Avg time: ${s.avgWaitMinutes} min`;
        }
      }catch{}
    }
    loadStats();
  </script>
</body>
</html>
