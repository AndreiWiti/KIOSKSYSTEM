<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
// Optional guard: comment out if you want to preview without login
// auth_require();
// $user = auth_user();
// if (!$user || strtolower((string)($user['role'] ?? '')) !== 'superadmin'){
//     header('Location: landing.php');
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrar Queue Dashboard - Admin Management</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    :root{
      --green:#0A3C2E;        /* deep */
      --mint:#0D8A58;         /* action */
      --paper:#EEE7CA;        /* card bg */
      --panel:#80928B;        /* blue-gray panel */
      --shadow:0 12px 28px rgba(0,0,0,.28);
    }
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;color:var(--green);background:#0d3d31}
    .hero-bg{position:fixed;inset:0;background:url('assets/images/university-entrance.png') center/cover no-repeat fixed;opacity:.12;pointer-events:none}
    .page{position:relative;min-height:100vh}
    .container{max-width:1200px;margin:0 auto;padding:20px}

    /* Header */
    .topbar{background:#08281f;border-bottom:4px solid #0b2f24;}
    .topbar .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:10px 20px}
    .brand{display:flex;align-items:center;gap:12px;color:#fff}
    .brand img{height:54px;width:54px;border-radius:50%;object-fit:cover}
    .brand h1{font-size:22px;line-height:1.2;margin:0;font-weight:800}
    .brand .muted{font-size:13px;opacity:.9}
    .avatar{display:grid;place-items:center;width:46px;height:46px;border-radius:999px;background:#0e4032;border:2px solid #0e6359;color:#fff;font-weight:700}

    /* Section Title pill */
    .section-title{display:block;margin:18px auto 18px auto;max-width:340px;text-align:center;background:var(--paper);border:2px solid var(--green);border-radius:28px;padding:10px 18px;font-weight:800;box-shadow:var(--shadow)}

    /* Grid of admin cards */
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    @media (max-width:980px){.grid{grid-template-columns:repeat(2,1fr)}}
    @media (max-width:640px){.grid{grid-template-columns:1fr}}

    .admin-card{background:var(--paper);border-radius:18px;border:2px solid var(--green);box-shadow:var(--shadow);padding:14px}
    .admin-card h3{margin:0 0 8px 0;font-size:18px}
    .panel{background:var(--panel);border-radius:14px;padding:12px;color:#fff}
    .panel .meta{font-size:12px;opacity:.85;display:flex;gap:10px}
    .panel .now{margin-top:4px;font-size:28px;font-weight:900;letter-spacing:1px}

    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:10px}
    .mini{background:#f3e6c9;border-radius:12px;padding:8px;text-align:center;border:1px solid #eadec3}
    .mini .label{font-size:12px;color:var(--green)}
    .mini .value{font-weight:800}

    .actions{display:flex;justify-content:space-between;gap:8px;margin-top:10px}
    .btn{background:var(--mint);color:#fff;border:none;border-radius:999px;padding:10px 14px;text-decoration:none;cursor:pointer;font-weight:700}
    .btn.alt{background:var(--green)}

    /* Lower sections */
    .section{background:var(--paper);border:2px solid var(--green);border-radius:18px;box-shadow:var(--shadow);padding:18px;margin:20px auto 30px auto;max-width:900px}
    .controls{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
    .controls .btn{width:100%}
    /* Queue Controls bar (centered, pill buttons) */
    .controls-bar{display:flex;justify-content:center;align-items:center;gap:28px;flex-wrap:wrap;margin:6px 0 6px 0}
    .controls-bar .btn{background:#cfe3d7;color:var(--green);border:2px solid var(--green);box-shadow:0 4px 10px rgba(0,0,0,.18);border-radius:999px;padding:10px 16px}
    .controls-bar .btn:focus{outline:3px solid #2f7f71;outline-offset:2px}
    .logs .btn{display:block;margin:0 auto}
  </style>
</head>
<body>
  <div class="hero-bg"></div>
  <div class="page">
    <div class="topbar">
      <div class="wrap container">
        <div class="brand">
          <img src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo"/>
          <div>
            <h1>Registrar Queue Dashboard</h1>
            <div id="globalStats" class="muted">Served today (All Admin): 33+ • Avg time: 0 min</div>
          </div>
        </div>
        <div class="avatar" title="Super Admin">SA</div>
      </div>
    </div>

    <div class="container">
      <div class="section-title">Admin Management</div>

      <div id="adminGrid" class="grid"></div>

      <div class="section" style="background:#EEE7CA;border:2px solid #0A3C2E;border-radius:24px;padding:16px;box-shadow:0 12px 28px rgba(0,0,0,.28)">
        <h3 style="margin:0 0 8px 0;">Queue Controls</h3>
        <div style="height:1px;background:#23433a55;margin:6px 0 12px 0"></div>
        <div class="controls-bar">
          <button class="btn" onclick="noop()">Pause All Queues</button>
          <button class="btn" onclick="noop()">Resume All Queues</button>
          <button class="btn" onclick="noop()">Reset Counts</button>
        </div>

        <h3 style="margin:18px 0 8px 0;">System Logs</h3>
        <div style="height:1px;background:#23433a55;margin:6px 0 12px 0"></div>
        <div style="text-align:center;">
          <a class="btn alt" href="admin_logs_all.php" style="display:inline-block;">View All Admin Actions</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Dynamic Super Admin functions with minimal UI changes
    const grid = document.getElementById('adminGrid');

    function adminCard(idx){
      return `
      <div class="admin-card">
        <h3>Admin ${idx}</h3>
        <div class="panel">
          <div class="meta" id="meta${idx}"> <span>Status: —</span> <span>Last: —</span> </div>
          <div class="now" id="now${idx}">—</div>
        </div>
        <div class="stats">
          <div class="mini"><div class="label">Served Today</div><div class="value" id="served${idx}">—</div></div>
          <div class="mini"><div class="label">Avg Time</div><div class="value" id="avg${idx}">—</div></div>
          <div class="mini"><div class="label">Queue</div><div class="value" id="qcount${idx}">—</div></div>
        </div>
        <div class="actions">
          <button class="btn" id="blockBtn${idx}" onclick="toggleBlock(${idx})">Block</button>
          <button class="btn alt" onclick="viewActivity(${idx})">View Log</button>
        </div>
      </div>`;
    }

    // Map logical admin index (1..6) to user_id when loaded
    const ADMIN_MAP = {}; // idx -> {id, name}

    async function fetchAdmins(){
      try{
        const res = await fetch('includes/admin_api.php?action=list_admins', {cache:'no-store'});
        const data = await res.json();
        if (!data.ok) return;
        // Ensure 6 cards exist
        grid.innerHTML = [1,2,3,4,5,6].map(i=>adminCard(i)).join('');
        data.admins.slice(0,6).forEach((adm, i)=>{
          const idx = i+1;
          ADMIN_MAP[idx] = { id: adm.id, name: adm.name };
          const status = adm.blocked ? 'Blocked' : (adm.current_action ? 'Active' : 'Idle');
          document.getElementById('meta'+idx).innerHTML = `<span>Status: ${status}</span> <span>Last: ${adm.last_activity || '—'}</span>`;
          document.getElementById('now'+idx).textContent = adm.current_action || 'Idle';
          document.getElementById('served'+idx).textContent = adm.metrics?.servedToday ?? '—';
          document.getElementById('avg'+idx).textContent = adm.metrics?.avgMinutes ?? '—';
          document.getElementById('qcount'+idx).textContent = adm.metrics?.queueAssignments || '—';
          const bb = document.getElementById('blockBtn'+idx);
          if (bb){ bb.textContent = adm.blocked ? 'Unblock' : 'Block'; }
        });
      } catch(e){ /* silent */ }
    }

    async function toggleBlock(idx){
      const meta = ADMIN_MAP[idx];
      if (!meta) return;
      // Determine current label
      const btn = document.getElementById('blockBtn'+idx);
      const willBlock = btn && btn.textContent.trim().toLowerCase() === 'block';
      const body = new URLSearchParams({ user_id: String(meta.id) });
      if (willBlock){ body.append('reason', prompt('Reason for block?','') || ''); }
      const action = willBlock ? 'block' : 'unblock';
      const res = await fetch(`includes/admin_api.php?action=${action}`, { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body });
      try { const data = await res.json(); if (data && data.ok){ fetchAdmins(); } } catch {}
    }

    async function viewActivity(idx){
      const meta = ADMIN_MAP[idx];
      if (!meta) return;
      // Navigate to the detailed Admin Logs page with selected user
      window.location.href = `admin_logs.php?user_id=${meta.id}`;
    }

    async function fetchSummary(){
      try{
        const res = await fetch('includes/admin_api.php?action=summary');
        const data = await res.json();
        if (data.ok){
          document.getElementById('globalStats').textContent = `Served today (All Admin): ${data.servedToday} • Avg time: ${data.avgWaitMinutes} min`;
        }
      }catch{}
    }

    // Keep existing buttons but not wired yet
    function noop(){ /* kept as placeholder for other sections */ }
    function openWindow(i){ window.open('window_dashboard.php', '_blank'); }
    function viewWindow(i){ window.location.href = 'window_dashboard.php'; }

    fetchAdmins();
    fetchSummary();
    setInterval(fetchAdmins, 5000);
    setInterval(fetchSummary, 10000);
  </script>
</body>
</html>
