<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
auth_require();
$user = auth_user();
if (!$user || strtolower((string)($user['role'] ?? '')) !== 'admin'){
    header('Location: landing.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Queue Dashboard - Registrar (<?php echo htmlspecialchars($user['window_label'] ?: $user['username'], ENT_QUOTES, 'UTF-8'); ?>)</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
      :root{ --green:#0A3C2E; --paper:#EEE7CA; --panel:#80928B; }
      body.admin{
        background: url('assets/images/university-entrance.png');
        background-size: cover; background-position:center center; background-attachment:fixed; background-repeat:no-repeat; min-height:100vh; margin:0;
        font-family: system-ui,-apple-system, Segoe UI, Roboto, Arial, sans-serif; color: var(--green);
      }
      .hero-grad{ position:fixed; inset:0; pointer-events:none; background:linear-gradient(180deg, rgba(5,31,24,0.85) 0%, rgba(5,31,24,0.55) 22%, rgba(5,31,24,0.00) 48%); }
      .container{ max-width:1100px; margin:0 auto; padding:16px 20px 24px; position:relative; }
      /* Header */
      .top{ display:flex; align-items:center; justify-content:space-between; }
      .brand{ display:flex; align-items:center; gap:12px; color:#e9f3f0; }
      .brand .logo{ width:54px; height:54px; border-radius:50%; object-fit:cover; background:transparent; clip-path:circle(50%);
        box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px var(--green), 0 2px 6px rgba(0,0,0,.28);
      }
      .brand h1{ margin:0; font-family:"Playfair Display","Times New Roman",serif; font-size:28px; font-weight:800; color:#e9f3f0; text-shadow:0 2px 6px rgba(0,0,0,.35); }
      .brand .muted{ margin-top:2px; color:#b9c7cf; text-shadow:0 1px 3px rgba(0,0,0,.28); }
      .avatar{ width:54px; height:54px; border-radius:50%; background:#0d2f24; border:2px solid #0e6359; box-shadow:0 8px 18px rgba(0,0,0,.35); display:grid; place-items:center; color:#fff; font-weight:800; }
      /* Grid */
      .grid{ display:grid; grid-template-columns:1fr 1fr; gap:22px; margin-top:16px; }
      .card{ background:var(--paper); border:2px solid var(--green); border-radius:24px; box-shadow:0 20px 36px rgba(0,0,0,.35); padding:14px 14px 16px; }
      .card h3{ margin:0 0 8px 0; }
      /* Controls card */
      .pill{ display:inline-block; background:#0d2f24; color:#f5f1e4; border-radius:999px; padding:6px 10px; font-weight:700; box-shadow:inset 0 2px 3px rgba(255,255,255,0.15), inset 0 -2px 3px rgba(0,0,0,0.25), 0 6px 16px rgba(0,0,0,0.25); font-size:12px; }
      .btn{ background:#0D8A58; color:#fff; border:none; border-radius:999px; padding:10px 14px; cursor:pointer; font-weight:800; box-shadow:0 8px 16px rgba(0,0,0,.28); }
      .btn.alt{ background:var(--green); color:#fff; }
      .btn.ghost{ background:#cfe3d7; color:var(--green); border:2px solid var(--green); }
      .nowbox{ background:#e1e9e3; border:1px solid #cddbd4; border-radius:16px; padding:10px; box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 10px 24px rgba(0,0,0,0.10); }
      .now{ font-family: system-ui,-apple-system, Segoe UI, Roboto, Arial, sans-serif; font-size:54px; font-weight:900; letter-spacing:2px; color:#0b3b2d; text-align:center; }
      /* Queue list */
      .queue-item{ display:flex; align-items:center; justify-content:space-between; padding:10px 8px; border-radius:12px; background:#f5eed6; border:1px solid #e6dcc1; box-shadow: inset 0 1px 0 rgba(255,255,255,.85), 0 6px 14px rgba(0,0,0,.08); margin-bottom:8px; }
      .meta{ font-size:12px; color:#64748b }
      .badge{ display:inline-block; border-radius:999px; padding:4px 8px; font-weight:700; }
      .badge.waiting{ background:#e7f3ef; color:#0b3b2d; border:1px solid #cddbd4; }
      .badge.hold{ background:#fff6d6; color:#6b4e16; border:1px solid #eadfb0; }
      .actions{ display:flex; gap:6px; align-items:center; }
      .hold-btn,.complete-btn{ background:var(--green); color:#fff; border:none; border-radius:999px; padding:8px 12px; font-weight:800; box-shadow:0 6px 14px rgba(0,0,0,.2); }
      @media (max-width: 900px){ .grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body class="admin">
    <div class="hero-grad"></div>
    <div class="container">
      <header class="top">
        <div class="brand">
          <img class="logo" src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
          <div>
            <h1>Registrar Queue Dashboard</h1>
            <div id="stats" class="muted">Served today: — • Avg time: —</div>
          </div>
        </div>
        <div class="avatar" id="profileBtn" title="Window Admin" tabindex="0" role="button" aria-label="Open Profile">WA</div>
      </header>

      <div class="grid">
        <section class="card">
          <h3>Controls</h3>
          <div style="margin:10px 0 8px; display:flex; gap:10px; flex-wrap:wrap;">
            <button id="nextBtn" class="btn alt">Next</button>
          </div>
          <div class="nowbox" style="margin-top:10px;">
            <div class="meta">Now Serving</div>
            <div id="nowServing" class="now">—</div>
          </div>
        </section>

        <section class="card">
          <h3>In Line:</h3>
          <div id="queueList"></div>
        </section>
      </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
    const listEl = document.getElementById('queueList');
    const nowEl = document.getElementById('nowServing');
    const statsEl = document.getElementById('stats');

    // Extract window number from window label (e.g., "Window 3")
    const windowLabel = '<?php echo addslashes($user['window_label'] ?? ''); ?>';
    const windowMatch = windowLabel.match(/(\d+)/);
    const windowNumber = windowMatch ? parseInt(windowMatch[1]) : 1;

    async function refresh(){
        const [list, display, stats] = await Promise.all([
            KioskApp.getJSON(`includes/queue.php?action=list&window=${windowNumber}`),
            KioskApp.getJSON(`includes/queue.php?action=display&window=${windowNumber}`),
            KioskApp.getJSON('includes/queue.php?action=stats'),
        ]);
        if (display.ok){ nowEl.textContent = display.serving ? display.serving.queue_number : '—'; }
        if (list.ok){
          listEl.innerHTML = list.items.map(item => `
            <div class="queue-item">
              <div>
                <div style="font-weight:800">${item.queue_number}</div>
                <div class="meta">${item.name} — ${item.department || ''} — ${item.purpose}</div>
              </div>
              <div class="actions">
                ${KioskApp.formatBadge(item.status)}
                <button class="hold-btn" onclick="hold(${item.id})">Hold</button>
                <button class="complete-btn" onclick="complete(${item.id})">Complete</button>
              </div>
            </div>
          `).join('');
        }
        if (stats.ok){ statsEl.textContent = `Served today: ${stats.servedToday} • Avg time: ${stats.avgWaitMinutes} min`; }
    }

    async function post(action, body){
        body.window = windowNumber;
        const res = await fetch(`includes/queue.php?action=${action}`, { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(body) });
        return await res.json();
    }

    async function hold(id){ await post('hold', { id }); refresh(); }
    async function complete(id){ await post('complete', { id }); refresh(); }

    // Wire Next button
    document.getElementById('nextBtn').addEventListener('click', async (e)=>{
      const btn = e.currentTarget; btn.disabled = true;
      try{
        const resp = await post('next', {});
        if (!resp.ok){ alert(resp.error || 'Failed to pick next'); }
        await refresh();
      } catch(err){ alert('Request failed'); }
      finally{ btn.disabled = false; }
    });

    // Initial load
    refresh();
    setInterval(refresh, 5000);
    // Profile navigation
    const profileBtn = document.getElementById('profileBtn');
    if (profileBtn){
      profileBtn.addEventListener('click', ()=>{ window.location.href = 'window_profile.php'; });
      profileBtn.addEventListener('keydown', (e)=>{ if (e.key === 'Enter'){ window.location.href = 'window_profile.php'; } });
    }
    </script>
</body>
</html>
