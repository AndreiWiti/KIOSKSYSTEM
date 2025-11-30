<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    if ($username === '' || $password === ''){
        $error = 'Please enter username and password.';
    } else if (!auth_login($username, $password)){
        $error = 'Invalid credentials.';
    } else {
        $user = auth_user();
        $role = strtolower((string)($user['role'] ?? ''));
        $uname = strtolower((string)($user['username'] ?? ''));
        if ($role === 'superadmin' || $uname === 'superadmin') {
            header('Location: super_admin_dashboard.php');
        } else if ($role === 'admin') {
            header('Location: window_dashboard.php');
        } else {
            header('Location: landing.php');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - DLSP Registrar Kiosk</title>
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
        /* top gradient overlay like screenshot */
        .bg-overlay { position: fixed; inset: 0; pointer-events: none; background: linear-gradient(180deg, rgba(5,31,24,0.85) 0%, rgba(5,31,24,0.55) 22%, rgba(5,31,24,0.00) 48%); }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: grid;
            place-items: center;
            min-height: 100vh;
        }
        /* Login card */
        .login-card {
            background: #EEE7CA;
            border: 2px solid #0A3C2E;
            border-radius: 32px;
            padding: 22px 24px 20px 24px;
            width: 100%;
            max-width: 540px;
            box-shadow: 0 24px 42px rgba(0,0,0,.42);
        }
        .card-head { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
        .card-head img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .card-title { margin: 0; font-size: 32px; font-weight: 800; color: #0A3C2E; line-height: 1; }
        .card-sub { margin: 4px 0 0 0; font-size: 14px; color: #173d31; font-weight: 700; }
        .divider { height: 1px; background:#23433a55; margin: 6px 0 12px 0; }
        /* Inputs: label + mint pill */
        .form-group { margin: 16px 0; }
        .label { display:block; font-weight:800; color:#4f6ea8; margin:0 0 6px 8px; font-size:15px; }
        .input-wrap { position: relative; }
        .input-pill { width: 100%; padding: 12px 42px 12px 14px; border-radius: 999px; border: 2px solid #0A3C2E; background: #cfe3d7; color:#0A3C2E; font-size: 15px; box-shadow: inset 0 0 0 1px rgba(0,0,0,.06); }
        .input-pill::placeholder { color: rgba(10,60,46,.7); }
        .toggle-eye { position:absolute; right:10px; top:50%; transform:translateY(-50%); background:#0A3C2E; color:#fff; border:none; width:34px; height:34px; border-radius:999px; cursor:pointer; display:grid; place-items:center; box-shadow: 0 4px 10px rgba(0,0,0,.28); }
        .toggle-eye:focus { outline:3px solid #2f7f71; outline-offset:2px; }
        /* Buttons row */
        .btn-row { display:flex; justify-content:center; gap:26px; margin-top: 12px; }
        .btn-pill { border-radius:999px; padding:10px 26px; font-weight:800; cursor:pointer; border:2px solid #0A3C2E; box-shadow:0 10px 18px rgba(0,0,0,.38); min-width: 180px; text-align:center; }
        .btn-ghost { background:#cfe3d7; color:#0A3C2E; }
        .btn-primary { background:#0A3C2E; color:#fff; }
        .error-message { color:#B91C1C; background:#FEE2E2; border:1px solid #fecaca; padding:.75rem 1rem; border-radius:10px; margin:8px 0 6px 0; text-align:center; font-size:.9rem; }
    </style>
</head>
<body class="kiosk">
    <div class="bg-overlay"></div>
    <div class="container">
        <main class="login-card" role="region" aria-labelledby="loginTitle">
            <div class="card-head">
                <img src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
                <div>
                    <h1 id="loginTitle" class="card-title">Admin Login</h1>
                    <div class="card-sub">Registrar • DLSP</div>
                </div>
            </div>
            <div class="divider"></div>

            <?php if ($error !== ''): ?>
                <div class="error-message"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post" class="login-form" autocomplete="on">
                <div class="form-group">
                    <label class="label">Username</label>
                    <div class="input-wrap">
                        <input class="input-pill" type="text" name="username" placeholder="Username" autocomplete="username" required />
                    </div>
                </div>
                <div class="form-group">
                    <label class="label">Password</label>
                    <div class="input-wrap">
                        <input id="pwd" class="input-pill" type="password" name="password" placeholder="Password" autocomplete="current-password" required />
                        <button type="button" class="toggle-eye" aria-label="Toggle password" onclick="togglePwd()">👁️</button>
                    </div>
                </div>
                <div class="btn-row">
                    <a href="forgot_password.php" class="btn-pill btn-ghost">Forget password</a>
                    <button type="submit" class="btn-pill btn-primary">Login</button>
                </div>
            </form>
        </main>
    </div>
    <script>
      function togglePwd(){
        const el = document.getElementById('pwd');
        if (!el) return;
        el.type = el.type === 'password' ? 'text' : 'password';
      }

    </script>
</body>
</html>
