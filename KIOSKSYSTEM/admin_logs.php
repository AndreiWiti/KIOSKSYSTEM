<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
auth_require();
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Logs - Registrar • DLSP</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    :root{
      --green:#0A3C2E;
      --mint:#0D8A58;
      --paper:#EEE7CA;
      --panel:#80928B;
      --ink:#2b3a35;
      --shadow:0 12px 28px rgba(0,0,0,.28);
    }
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;color:var(--green);background:#0d3d31}
    .hero-bg{position:fixed;inset:0;background:url('assets/images/university-entrance.png') center/cover no-repeat fixed;opacity:.12;pointer-events:none}
    .page{position:relative;min-height:100vh}
    .container{max-width:1200px;margin:0 auto;padding:20px}

    .topbar{background:#08281f;border-bottom:4px solid #0b2f24;}
    .topbar .wrap{display:flex;align-items:center;gap:12px;padding:10px 20px}
    .brand{display:flex;align-items:center;gap:12px;color:#fff}
    .brand img{height:54px;width:54px;border-radius:50%;object-fit:cover}
    .brand h1{font-size:22px;line-height:1.2;margin:0;font-weight:800}
    .brand .muted{font-size:13px;opacity:.9}

    .card{background:var(--paper);border:2px solid var(--green);border-radius:24px;box-shadow:var(--shadow);padding:18px}
    .layout{display:grid;grid-template-columns:1.3fr .7fr;gap:22px}
    @media (max-width:900px){.layout{grid-template-columns:1fr;}}

    .title{font-size:28px;font-weight:900;margin:4px 0 14px 0;color:var(--ink)}
    .meta{font-size:13px;line-height:1.5;color:#23433a}
    .pill{display:inline-block;background:#e1d9b8;border:1px solid var(--green);border-radius:999px;padding:4px 10px;font-weight:700;margin-left:6px}

    .panel{background:var(--panel);color:#fff;border-radius:16px;padding:14px}
    .panel h4{margin:0 0 10px 0}

    .log-table{width:100%;border-collapse:separate;border-spacing:0 6px;font-size:14px}
    .log-table th{font-weight:800;text-align:left;opacity:.95}
    .log-table td,.log-table th{padding:6px 10px}
    .log-row{background:#6d7f78;color:#fff;border-radius:10px}

    .sidebar .quickbar{display:flex;align-items:center;justify-content:space-between;margin:4px 0 8px}
    .sidebar .quickbar .title{font-weight:900;color:var(--green)}
    .btn{background:var(--mint);color:#fff;border:none;border-radius:999px;padding:10px 14px;text-decoration:none;cursor:pointer;font-weight:700;display:inline-block;box-shadow:var(--shadow)}
    .btn.alt{background:var(--green)}
    .btn.back{background:var(--green); color:#fff; padding:8px 16px; border:2px solid #0b2f24; box-shadow:0 4px 10px rgba(0,0,0,.18)}
    .btn.mint{background:#cfe3d7;color:var(--green);border:2px solid var(--green)}
    .btn.block{display:block;width:auto;text-align:center;margin:8px 0}
    .sidebar .divider{height:1px;background:#23433a33;margin:6px 0 10px 0}
    .sidebar .stack{display:flex;flex-direction:column;gap:10px;align-items:center}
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
            <h1>Admin Logs</h1>
            <div class="muted">Registrar • DLSP</div>
          </div>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="card">
        <div class="layout">
          <div>
            <div class="title">Admin Overview</div>
            <div class="meta" id="adminMeta">
              <div>Team: <span class="pill" id="adminWindow">—</span></div>
              <div>Account: <span id="adminName">—</span></div>
              <div>Current Action: <span class="pill" id="adminNow">—</span></div>
              <div>Logs: <span id="logRange">Today</span></div>
            </div>

            <div class="panel" style="margin-top:14px">
              <h4>Activity Log <span style="font-weight:400">(Today)</span></h4>
              <table class="log-table">
                <thead>
                  <tr>
                    <th>Time</th>
                    <th>Action</th>
                    <th>Queue</th>
                    <th>Details</th>
                  </tr>
                </thead>
                <tbody id="logBody"></tbody>
              </table>
            </div>
          </div>

          <div class="sidebar">
            <div class="quickbar">
              <div class="title">Quick<br/>Action</div>
              <button class="btn back" onclick="goBack()">Back</button>
            </div>
            <div class="divider"></div>
            <div class="stack">
              <button class="btn mint" onclick="exportLog()">Export This Log</button>
              <button id="blockBtn" class="btn mint" onclick="toggleBlock()">Block This Admin</button>
              <button class="btn mint" onclick="window.print()">Print</button>
            </div>

            <!-- Switch Admin removed by request -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const qs = new URLSearchParams(location.search);
    let currentId = parseInt(qs.get('user_id')||'0', 10) || 0;
    const logBody = document.getElementById('logBody');

    function goBack(){ history.length > 1 ? history.back() : (location.href='super_admin_dashboard.php'); }

    function fmtTime(ts){
      try{ const d=new Date(ts.replace(' ','T')); return d.toLocaleString([], {year:'numeric',month:'short',day:'2-digit',hour:'2-digit', minute:'2-digit'}); }catch{ return ts; }
    }

    function parseMeta(meta){
      if (!meta) return {};
      if (typeof meta === 'object') return meta;
      try { return JSON.parse(meta); } catch { return { _raw: String(meta) }; }
    }

    function parseQueue(meta){
      const obj = parseMeta(meta);
      if (obj.queue || obj.queue_number) return obj.queue || obj.queue_number;
      const m = String(obj._raw || meta || '').match(/REG[- ]?(\d+)/i); return m? `REG-${m[1]}` : '';
    }

    function detailsText(meta, action){
      const m = parseMeta(meta);
      const kv = [];
      const push = (k,v)=>{ if (v!==undefined && v!==null && String(v)!=='') kv.push(`${k}: ${v}`); };
      // Common queue fields
      push('Queue', m.queue || m.queue_number);
      push('Student ID', m.student_id);
      push('Name', m.name);
      push('Department', m.department);
      push('Purpose', m.purpose);
      push('Window', m.window_number);
      push('From', m.prev_status);
      push('To', m.new_status);
      // Admin ops
      if (action === 'block' && (m.reason || typeof meta === 'string')){
        push('Reason', m.reason ?? (m._raw || meta));
      }
      if (action === 'permissions_set'){
        if (typeof m === 'object' && !('_raw' in m)){
          push('can_serve', m.serve ?? m.can_serve);
          push('can_hold', m.hold ?? m.can_hold);
          push('can_reports', m.reports ?? m.can_reports);
        }
      }
      // Fallback raw meta if nothing parsed
      if (kv.length === 0 && m._raw){ kv.push(m._raw); }
      return kv.join(' • ');
    }

    async function loadAdmins(){
      const res = await fetch('includes/admin_api.php?action=list_admins', {cache:'no-store'});
      const data = await res.json();
      if (!data.ok) return;
      const admins = data.admins || [];
      if (!currentId && admins[0]) currentId = admins[0].id;
      const selected = admins.find(a=>a.id==currentId) || admins[0];
      renderAdminMeta(selected);
      await loadLogs();
    }

    function renderAdminMeta(a){
      document.getElementById('adminName').textContent = a?.name || '—';
      document.getElementById('adminWindow').textContent = a?.window || '—';
      document.getElementById('adminNow').textContent = a?.current_action || '—';
      const bb = document.getElementById('blockBtn');
      if (bb) bb.textContent = a && a.blocked ? 'Unblock This Admin' : 'Block This Admin';
    }

    // Switch Admin control removed

    async function loadLogs(){
      logBody.innerHTML = '';
      if (!currentId) { logBody.innerHTML = `<tr class="log-row"><td colspan="4">Select an admin to view activity.</td></tr>`; return; }
      try{
        const res = await fetch(`includes/admin_api.php?action=activity_log&user_id=${currentId}`);
        const data = await res.json();
        if (!data.ok){
          logBody.innerHTML = `<tr class="log-row"><td colspan="4">Unable to load logs: ${data.error || 'Unknown error'}</td></tr>`;
          return;
        }
        const items = data.items || [];
        if (items.length === 0){
          logBody.innerHTML = `<tr class="log-row"><td colspan="4">No activity yet for this admin.</td></tr>`;
          return;
        }
        logBody.innerHTML = items.map(it=>{
          const q = parseQueue(it.meta);
          const details = detailsText(it.meta, it.action||'');
          return `<tr class="log-row">
            <td>${fmtTime(it.created_at||'')}</td>
            <td>${it.action||''}</td>
            <td>${q}</td>
            <td>${details||''}</td>
          </tr>`;
        }).join('');
      }catch(e){
        logBody.innerHTML = `<tr class="log-row"><td colspan="4">Failed to load logs. ${e && e.message ? e.message : ''}</td></tr>`;
      }
    }

    async function toggleBlock(){
      if (!currentId) return;
      const btn = document.getElementById('blockBtn');
      const willBlock = btn.textContent.toLowerCase().includes('block');
      const action = willBlock ? 'block' : 'unblock';
      const body = new URLSearchParams({ user_id: String(currentId) });
      if (willBlock){ const reason = prompt('Reason for block?',''); if (reason!==null) body.append('reason', reason); }
      const res = await fetch(`includes/admin_api.php?action=${action}`, { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body });
      try{ const data = await res.json(); if (data.ok){ loadAdmins(); } }catch{}
    }

    function exportLog(){
      const rows = [['Time','Action','Queue','Details']];
      document.querySelectorAll('#logBody tr').forEach(tr=>{
        const tds = [...tr.children].map(td=>`"${(td.textContent||'').replace(/"/g,'""')}"`);
        rows.push(tds);
      });
      const csv = rows.map(r=>r.join(',')).join('\n');
      const blob = new Blob([csv], {type:'text/csv'});
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = 'admin_activity_log.csv';
      a.click();
      URL.revokeObjectURL(a.href);
    }

    loadAdmins();
  </script>
</body>
</html>
